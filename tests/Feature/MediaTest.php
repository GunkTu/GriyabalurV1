<?php

namespace Tests\Feature;

use App\Cms\ContentRepository;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    private array $created = [];

    protected function tearDown(): void
    {
        foreach ($this->created as $path) {
            @unlink($path);
        }
        parent::tearDown();
    }

    private function editor(): User
    {
        return User::factory()->create(['role' => 'editor', 'is_active' => true]);
    }

    private function png(string $name = 'photo.png'): UploadedFile
    {
        return UploadedFile::fake()->image($name, 1600, 1000);
    }

    public function test_an_uploaded_photo_is_reencoded_to_webp_and_listed(): void
    {
        $res = $this->actingAs($this->editor())->postJson('/cms/media', ['file' => $this->png()])->assertOk();

        $media = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($media->path);

        $this->assertSame('image', $media->kind);
        $this->assertStringEndsWith('.webp', $media->path);
        $this->assertFileExists(public_path($media->path));
        $this->assertSame('image/webp', (new \finfo(FILEINFO_MIME_TYPE))->file(public_path($media->path)));
        $this->assertNotSame('photo.png', basename($media->path)); // random name, never the user's
        $res->assertJsonPath('media.id', $media->id);
    }

    public function test_disguised_files_are_rejected(): void
    {
        $fake = UploadedFile::fake()->createWithContent('shell.png', '<?php echo "pwned";');
        $this->actingAs($this->editor())->postJson('/cms/media', ['file' => $fake])->assertStatus(422);

        $php = UploadedFile::fake()->createWithContent('shell.php', '<?php echo 1;');
        $this->actingAs($this->editor())->postJson('/cms/media', ['file' => $php])->assertStatus(422);

        $this->assertSame(0, Media::where('source', '!=', 'builtin')->count());
    }

    public function test_guests_cannot_upload(): void
    {
        $this->postJson('/cms/media', ['file' => $this->png()])->assertStatus(401);
    }

    public function test_a_photo_added_to_the_draft_uses_library_data_not_client_data(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->postJson('/cms/media', ['file' => $this->png()])->assertOk();
        $media = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($media->path);

        $repo = app(ContentRepository::class);
        $this->actingAs($editor)->postJson('/cms/op', [
            'op' => 'insert', 'path' => 'photos', 'media_id' => $media->id, 'src' => '/evil.js', 'rev' => $repo->draft()->edit_count,
        ])->assertOk();

        $photos = $repo->draft()->data['photos'];
        $this->assertSame($media->path, end($photos)['src']);
    }

    private function pdfFile(string $body = '', string $name = 'jurnal.pdf'): UploadedFile
    {
        $content = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R ".$body." >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [] /Count 0 >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_a_pdf_can_be_uploaded_and_is_listed_as_pdf(): void
    {
        $this->actingAs($this->editor())->postJson('/cms/media', ['file' => $this->pdfFile()])->assertOk()
            ->assertJsonPath('media.kind', 'pdf');

        $media = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($media->path);
        $this->assertStringEndsWith('.pdf', $media->path);
        $this->assertFileExists(public_path($media->path));
    }

    public function test_pdfs_with_scripts_or_a_fake_body_are_rejected(): void
    {
        $this->actingAs($this->editor())
            ->postJson('/cms/media', ['file' => $this->pdfFile('/OpenAction << /S /JavaScript /JS (x) >>')])->assertStatus(422);

        $fake = UploadedFile::fake()->createWithContent('x.pdf', '<?php echo 1;');
        $this->actingAs($this->editor())->postJson('/cms/media', ['file' => $fake])->assertStatus(422);
    }

    public function test_a_pdf_can_be_attached_to_and_removed_from_a_journal_entry(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->postJson('/cms/media', ['file' => $this->pdfFile()])->assertOk();
        $media = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($media->path);
        $repo = app(ContentRepository::class);

        $this->actingAs($editor)->postJson('/cms/op', ['op' => 'pdf', 'path' => 'research.items.@journal-balur', 'media_id' => $media->id, 'rev' => $repo->draft()->edit_count])->assertOk();
        $entry = collect($repo->draft()->data['research']['items'])->firstWhere('id', 'journal-balur');
        $this->assertSame($media->path, $entry['pdf']['src']);

        // visitors see it only after publishing
        $this->get('/')->assertDontSee($media->path);
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]))->postJson('/cms/publish', ['acknowledge' => true])->assertOk();
        auth()->logout();
        $this->get('/')->assertSee($media->path, false)->assertSee('Preview PDF', false);

        $this->actingAs($editor)->postJson('/cms/op', ['op' => 'pdf', 'path' => 'research.items.@journal-balur', 'rev' => $repo->draft()->edit_count])->assertOk();
        $this->assertNull(collect($repo->draft()->data['research']['items'])->firstWhere('id', 'journal-balur')['pdf']);
    }

    public function test_an_image_cannot_be_used_as_a_journal_pdf(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->postJson('/cms/media', ['file' => $this->png()])->assertOk();
        $image = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($image->path);

        $this->actingAs($editor)->postJson('/cms/op', ['op' => 'pdf', 'path' => 'research.items.@journal-balur', 'media_id' => $image->id, 'rev' => app(ContentRepository::class)->draft()->edit_count])
            ->assertStatus(422);
    }

    public function test_a_new_journal_entry_can_be_created_with_a_pdf_in_one_step(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->postJson('/cms/media', ['file' => $this->pdfFile()])->assertOk();
        $media = Media::latest('id')->firstOrFail();
        $this->created[] = public_path($media->path);
        $repo = app(ContentRepository::class);

        $this->actingAs($editor)->postJson('/cms/op', [
            'op' => 'insert', 'path' => 'research.items', 'media_id' => $media->id, 'rev' => $repo->draft()->edit_count,
            'fields' => ['title' => ['id' => 'Judul Uji', 'en' => ''], 'meta' => ['id' => 'A · B · 2024', 'en' => '']],
        ])->assertOk();

        $entry = collect($repo->draft()->data['research']['items'])->last();
        $this->assertSame('Judul Uji', $entry['title']['en']);
        $this->assertSame($media->path, $entry['pdf']['src']);
    }
}
