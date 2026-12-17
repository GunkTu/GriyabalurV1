<?php

namespace Tests\Feature;

use App\Cms\CmsException;
use App\Cms\ContentRepository;
use App\Cms\StaleDraft;
use App\Models\ContentRevision;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsFlowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function editor(): User
    {
        return User::factory()->create(['role' => 'editor', 'is_active' => true]);
    }

    private function repo(): ContentRepository
    {
        return app(ContentRepository::class);
    }

    private function edit(User $user, string $path, string $value, ?int $rev = null)
    {
        $rev ??= $this->repo()->draft()->edit_count;

        return $this->actingAs($user)->postJson('/cms/op', ['op' => 'set', 'path' => $path, 'value' => $value, 'rev' => $rev]);
    }

    // ---- public page -----------------------------------------------------------

    public function test_public_page_shows_published_content_without_editor_markup(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Rumah Sehat Mertasari', $html);
        $this->assertStringNotContainsString('data-edit=', $html);
        $this->assertStringNotContainsString('cms-bar', $html);
        $this->assertStringContainsString('noindex', $html);
    }

    public function test_draft_edits_do_not_reach_the_public_page_until_published(): void
    {
        $admin = $this->admin();
        $this->edit($admin, 'hero.title.line1.id', 'Judul Draf Uji')->assertOk();

        $this->get('/')->assertDontSee('Judul Draf Uji');
        $this->actingAs($admin)->get('/edit/preview')->assertSee('Judul Draf Uji');

        $this->actingAs($admin)->postJson('/cms/publish', ['acknowledge' => true])->assertOk();
        auth()->logout();
        $this->get('/')->assertSee('Judul Draf Uji');
    }

    public function test_price_is_formatted_per_language_after_publish(): void
    {
        $admin = $this->admin();
        $this->edit($admin, 'pricing.services.@balur-therapy.price', '375000')->assertOk();
        $this->actingAs($admin)->postJson('/cms/publish', ['acknowledge' => true])->assertOk();

        $this->get('/')->assertSee('Rp375,000', false)->assertSee('Rp375.000', false);
    }

    public function test_hidden_items_and_sections_disappear_for_visitors_and_leave_no_dead_links(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->postJson('/cms/op', ['op' => 'hide', 'path' => 'faq', 'hidden' => true, 'rev' => $this->repo()->draft()->edit_count])->assertOk();
        $this->actingAs($admin)->postJson('/cms/op', ['op' => 'hide', 'path' => 'pricing.services.@consultation', 'hidden' => true, 'rev' => $this->repo()->draft()->edit_count])->assertOk();
        $this->actingAs($admin)->postJson('/cms/publish', ['acknowledge' => true])->assertOk();
        auth()->logout();

        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('id="therapy"', $html);
        $this->assertStringNotContainsString('href="#therapy"', $html);
        $this->assertStringNotContainsString('id="service-consultation"', $html);
        $this->assertStringContainsString('id="service-balur-therapy"', $html);
    }

    // ---- access ------------------------------------------------------------------

    public function test_guests_cannot_reach_the_editor(): void
    {
        $this->get('/edit')->assertRedirect('/login');
        $this->postJson('/cms/op', [])->assertStatus(401);
    }

    public function test_inactive_accounts_are_refused(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'is_active' => false]);
        $this->actingAs($user)->get('/edit')->assertForbidden();
    }

    public function test_editor_can_edit_but_not_publish_discard_or_toggle_maintenance(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor)->get('/edit')->assertOk();
        $this->edit($editor, 'hero.description.id', 'Diedit editor')->assertOk();

        $this->actingAs($editor)->postJson('/cms/publish', ['acknowledge' => true])->assertForbidden();
        $this->actingAs($editor)->postJson('/cms/discard')->assertForbidden();
        $this->actingAs($editor)->postJson('/cms/maintenance', ['enabled' => true])->assertForbidden();
        $this->assertFalse((bool) Setting::read('maintenance.enabled', false));
    }

    // ---- editing rules -----------------------------------------------------------

    public function test_stale_editor_gets_409_and_nothing_is_overwritten(): void
    {
        $admin = $this->admin();
        $rev = $this->repo()->draft()->edit_count;
        $this->edit($admin, 'hero.description.id', 'Pertama', $rev)->assertOk();
        $this->edit($admin, 'hero.description.id', 'Kedua', $rev)->assertStatus(409);

        $this->assertSame('Pertama', $this->repo()->draft()->data['hero']['description']['id']);
    }

    public function test_invalid_ops_are_rejected(): void
    {
        $admin = $this->admin();
        $this->edit($admin, 'site.whatsapp', '1')->assertStatus(403);
        $this->edit($admin, 'hero.description.en', '   ')->assertStatus(422);
        $this->edit($admin, 'nope.nothing', 'x')->assertStatus(403);
    }

    // ---- publish / restore ---------------------------------------------------------

    public function test_publish_creates_a_new_version_and_archives_the_old_one(): void
    {
        $admin = $this->admin();
        $v1 = $this->repo()->currentPublished();
        $this->edit($admin, 'hero.description.id', 'Versi dua')->assertOk();

        $version = $this->repo()->publish($admin, 'catatan', true);

        $this->assertSame($v1->version + 1, $version);
        $this->assertSame(ContentRevision::ARCHIVED, $v1->fresh()->status);
        $this->assertSame('Versi dua', $this->repo()->published()['hero']['description']['id']);
        $this->assertSame(1, ContentRevision::where('status', ContentRevision::PUBLISHED)->count());
    }

    public function test_warnings_need_acknowledgement(): void
    {
        $this->expectException(CmsException::class);
        $this->repo()->publish($this->admin(), null, false);
    }

    public function test_publish_is_blocked_when_a_visible_language_is_empty(): void
    {
        $admin = $this->admin();
        $draft = $this->repo()->draft();
        $data = $draft->data;
        $data['hero']['description']['en'] = '';
        $draft->update(['data' => $data]);

        $this->actingAs($admin)->postJson('/cms/publish', ['acknowledge' => true])->assertStatus(422);
        $this->assertSame(1, ContentRevision::where('status', ContentRevision::PUBLISHED)->count());
        $this->assertSame(1, (int) $this->repo()->currentPublished()->version);
    }

    public function test_restore_copies_an_old_version_into_the_draft_only(): void
    {
        $admin = $this->admin();
        $this->edit($admin, 'hero.description.id', 'Versi dua')->assertOk();
        $this->repo()->publish($admin, null, true);
        $v1 = ContentRevision::where('version', 1)->firstOrFail();

        $this->repo()->restore($v1, $admin);

        $this->assertNotSame('Versi dua', $this->repo()->draft()->data['hero']['description']['id']);
        $this->assertSame('Versi dua', $this->repo()->published()['hero']['description']['id']);
    }

    public function test_discard_resets_the_draft_to_the_live_version(): void
    {
        $admin = $this->admin();
        $this->edit($admin, 'hero.description.id', 'Buang saya')->assertOk();
        $this->assertTrue($this->repo()->hasUnpublishedChanges());

        $this->actingAs($admin)->postJson('/cms/discard')->assertOk();
        $this->assertFalse($this->repo()->hasUnpublishedChanges());
    }

    public function test_change_throws_stale_draft_directly(): void
    {
        $repo = $this->repo();
        $repo->draft();
        $this->expectException(StaleDraft::class);
        $repo->change(fn ($d) => ['doc' => $d, 'action' => 'x', 'target' => 'x', 'summary' => 'x'], null, 999);
    }

    // ---- maintenance -----------------------------------------------------------------

    public function test_maintenance_mode_shows_503_to_guests_only(): void
    {
        $admin = $this->admin();
        Setting::write('maintenance.enabled', true);

        $this->get('/')->assertStatus(503)->assertHeader('Retry-After');
        $this->actingAs($admin)->get('/')->assertOk();
        auth()->logout();
        $this->get('/edit')->assertRedirect('/login'); // never 503
        $this->get('/admin/login')->assertOk();

        Setting::write('maintenance.enabled', false);
        $this->get('/')->assertOk();
    }

    public function test_admin_can_toggle_maintenance_through_the_editor_endpoint(): void
    {
        $this->actingAs($this->admin())->postJson('/cms/maintenance', ['enabled' => true])->assertOk();
        $this->assertTrue((bool) Setting::read('maintenance.enabled'));
    }
}
