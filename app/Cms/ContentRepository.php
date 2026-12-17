<?php

namespace App\Cms;

use App\Models\ContentLog;
use App\Models\ContentRevision;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Reads and writes the content document.
 *
 * There is one published row (what visitors see), one draft row (what the
 * editors change) and any number of archived rows (older published versions).
 */
class ContentRepository
{
    /** The live document. Seeds the sample content on first use. */
    public function published(): array
    {
        return $this->currentPublished()->data;
    }

    public function currentPublished(): ContentRevision
    {
        return ContentRevision::query()
            ->where('status', ContentRevision::PUBLISHED)
            ->latest('id')
            ->first() ?? $this->seed();
    }

    public function draft(): ContentRevision
    {
        $draft = ContentRevision::query()->where('status', ContentRevision::DRAFT)->latest('id')->first();

        return $draft ?? ContentRevision::create([
            'status' => ContentRevision::DRAFT,
            'data' => $this->currentPublished()->data,
            'edit_count' => 0,
        ]);
    }

    public function hasUnpublishedChanges(): bool
    {
        return Doc::canonical($this->draft()->data) !== Doc::canonical($this->currentPublished()->data);
    }

    public function seed(): ContentRevision
    {
        return DB::transaction(function () {
            $existing = ContentRevision::query()->where('status', ContentRevision::PUBLISHED)->latest('id')->first();
            if ($existing) {
                return $existing;
            }
            $data = DefaultContent::make();
            ContentRevision::create(['status' => ContentRevision::DRAFT, 'data' => $data, 'edit_count' => 0]);

            return ContentRevision::create([
                'status' => ContentRevision::PUBLISHED,
                'version' => 1,
                'data' => $data,
                'note' => 'Konten contoh awal',
                'published_at' => now(),
            ]);
        });
    }

    /**
     * Change the draft. $expectedEdit is the edit counter the editor loaded;
     * if the draft moved on since, nothing is overwritten (PRD "Koreksi").
     *
     * @param  callable(array):array{doc:array,action:string,target:string,summary:string}  $change
     * @return array{revision: ContentRevision, result: array}
     */
    public function change(callable $change, ?User $user, ?int $expectedEdit = null): array
    {
        return DB::transaction(function () use ($change, $user, $expectedEdit) {
            $this->draft(); // make sure it exists before locking
            $draft = ContentRevision::query()->where('status', ContentRevision::DRAFT)->lockForUpdate()->latest('id')->firstOrFail();

            if ($expectedEdit !== null && $draft->edit_count !== $expectedEdit) {
                throw new StaleDraft();
            }

            $result = $change($draft->data);
            $draft->data = $result['doc'];
            $draft->edit_count++;
            $draft->user_id = $user?->id ?? $draft->user_id;
            $draft->save();

            ContentLog::record($user, $result['action'], $result['target'], $result['summary']);

            return ['revision' => $draft, 'result' => $result];
        });
    }

    /** Make the draft the live version. Returns the new version number. */
    public function publish(User $user, ?string $note = null, bool $acknowledgeWarnings = false): int
    {
        return DB::transaction(function () use ($user, $note, $acknowledgeWarnings) {
            $this->draft(); // make sure it exists before locking
            $draft = ContentRevision::query()->where('status', ContentRevision::DRAFT)->lockForUpdate()->latest('id')->firstOrFail();

            $check = PublishChecker::check($draft->data);
            if ($check['errors']) {
                throw new CmsException('Draf belum bisa diterbitkan: '.implode(' ', $check['errors']));
            }
            if ($check['warnings'] && ! $acknowledgeWarnings) {
                throw new CmsException('Ada peringatan yang perlu dikonfirmasi sebelum menerbitkan.', 409);
            }

            $current = $this->currentPublished();
            $version = ((int) ContentRevision::query()->max('version')) + 1;

            ContentRevision::query()->where('status', ContentRevision::PUBLISHED)->update(['status' => ContentRevision::ARCHIVED]);

            ContentRevision::create([
                'status' => ContentRevision::PUBLISHED,
                'version' => $version,
                'data' => $draft->data,
                'note' => $note ? mb_substr(trim($note), 0, 255) : null,
                'user_id' => $user->id,
                'published_at' => now(),
            ]);

            $draft->note = null;
            $draft->save();

            ContentLog::record($user, 'publish', 'v'.$version, 'Menerbitkan versi '.$version.' (menggantikan v'.$current->version.')', $version);

            return $version;
        });
    }

    /** Throw the draft away and start again from the live version. */
    public function discard(User $user): void
    {
        $this->change(function () use ($user) {
            return [
                'doc' => $this->currentPublished()->data,
                'action' => 'discard',
                'target' => 'draft',
                'summary' => 'Membuang draf dan kembali ke versi terbit',
            ];
        }, $user);
    }

    /** Copy an older version into the draft. The live version stays as it is. */
    public function restore(ContentRevision $revision, User $user): void
    {
        if (! in_array($revision->status, [ContentRevision::PUBLISHED, ContentRevision::ARCHIVED], true)) {
            throw new CmsException('Hanya versi yang pernah terbit yang bisa dipulihkan.');
        }

        $this->change(fn () => [
            'doc' => $revision->data,
            'action' => 'restore',
            'target' => 'v'.$revision->version,
            'summary' => 'Memulihkan versi '.$revision->version.' sebagai draf baru',
        ], $user);
    }
}
