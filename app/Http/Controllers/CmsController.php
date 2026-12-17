<?php

namespace App\Http\Controllers;

use App\Cms\CmsException;
use App\Cms\ContentRepository;
use App\Cms\DocumentEditor;
use App\Cms\MediaService;
use App\Cms\PublishChecker;
use App\Models\ContentLog;
use App\Models\Media;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The in-page editor: renders the draft with editing tools, and the JSON API those tools call.
 * Every action is authorised by the `cms` middleware (editor) or `cms:admin` on the route.
 */
class CmsController extends Controller
{
    public function __construct(private ContentRepository $content, private SiteContent $site)
    {
    }

    /** The draft, drawn with editing tools. */
    public function edit(Request $request): View
    {
        app()->instance('cms.editing', true);
        $user = $request->user();
        $draft = $this->content->draft();

        $data = $this->site->heritage($draft->data, true, false);
        $data['cms'] = [
            'rev' => $draft->edit_count,
            'canPublish' => $user->isAdmin(),
            'dirty' => $this->content->hasUnpublishedChanges(),
            'version' => $this->content->currentPublished()->version,
            'maintenance' => (bool) Setting::read('maintenance.enabled', false),
            'userName' => $user->name,
            'photos' => $draft->data['photos'],
            'video' => $draft->data['gallery']['video'],
            'urls' => [
                'op' => route('cms.op'),
                'media' => route('cms.media'),
                'check' => route('cms.check'),
                'publish' => route('cms.publish'),
                'discard' => route('cms.discard'),
                'maintenance' => route('cms.maintenance'),
                'preview' => route('cms.preview'),
                'admin' => url('/admin'),
                'history' => url('/admin/content-revisions'),
                'settings' => url('/admin/site-settings'),
                'site' => url('/'),
            ],
        ];

        return view('heritage', $data);
    }

    /** The draft exactly as visitors would see it once published, with no tools. */
    public function preview(Request $request): View
    {
        app()->instance('cms.editing', false);
        $data = $this->site->heritage($this->content->draft()->data, false, false);
        $data['canEdit'] = true;
        $data['previewBanner'] = ['edit' => route('cms.edit')];

        return view('heritage', $data);
    }

    public function op(Request $request): JsonResponse
    {
        $input = $request->validate([
            'rev' => ['required', 'integer', 'min:0'],
            'op' => ['required', 'string', 'in:set,insert,remove,move,hide,image,video,pdf'],
            'path' => ['nullable', 'string', 'max:200'],
            'value' => ['nullable'],
            'after' => ['nullable', 'string', 'max:80'],
            'dir' => ['nullable', 'integer', 'in:-1,1'],
            'hidden' => ['nullable', 'boolean'],
            'media_id' => ['nullable', 'integer'],
            'fields' => ['nullable', 'array', 'max:12'],
        ]);

        $op = $input;
        if (isset($input['media_id'])) {
            $media = Media::find($input['media_id']);
            if (! $media) {
                throw new CmsException('Media tidak ditemukan di pustaka.', 404);
            }
            $op['media'] = MediaService::describe($media);
        }

        $out = $this->content->change(
            fn (array $doc) => DocumentEditor::apply($doc, $op),
            $request->user(),
            (int) $input['rev'],
        );

        return response()->json([
            'ok' => true,
            'rev' => $out['revision']->edit_count,
            'reload' => $out['result']['reload'],
            'dirty' => $this->content->hasUnpublishedChanges(),
            'photos' => $out['revision']->data['photos'],
            'video' => $out['revision']->data['gallery']['video'],
        ]);
    }

    public function check(): JsonResponse
    {
        $draft = $this->content->draft();

        return response()->json(PublishChecker::check($draft->data) + [
            'dirty' => $this->content->hasUnpublishedChanges(),
        ]);
    }

    public function publish(Request $request): JsonResponse
    {
        $input = $request->validate([
            'note' => ['nullable', 'string', 'max:255'],
            'acknowledge' => ['nullable', 'boolean'],
        ]);

        $version = $this->content->publish($request->user(), $input['note'] ?? null, (bool) ($input['acknowledge'] ?? false));

        return response()->json(['ok' => true, 'version' => $version]);
    }

    public function discard(Request $request): JsonResponse
    {
        $this->content->discard($request->user());

        return response()->json(['ok' => true]);
    }

    public function media(): JsonResponse
    {
        return response()->json([
            'media' => Media::query()->latest('id')->get()->map(fn (Media $m) => MediaService::describe($m))->values(),
        ]);
    }

    public function upload(Request $request, MediaService $service): JsonResponse
    {
        $request->validate(['file' => ['required', 'file']]);
        $media = $service->store($request->file('file'), $request->user());
        ContentLog::record($request->user(), 'upload', $media->path, 'Mengunggah '.$media->original_name);

        return response()->json(['ok' => true, 'media' => MediaService::describe($media)]);
    }

    public function maintenance(Request $request): JsonResponse
    {
        $input = $request->validate(['enabled' => ['required', 'boolean']]);
        Setting::write('maintenance.enabled', (bool) $input['enabled']);
        ContentLog::record($request->user(), 'settings', 'maintenance', $input['enabled'] ? 'Mengaktifkan mode pemeliharaan' : 'Menonaktifkan mode pemeliharaan');

        return response()->json(['ok' => true, 'enabled' => (bool) $input['enabled']]);
    }
}
