<?php

namespace Database\Seeders;

use App\Cms\ContentRepository;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First published version and first draft, from the sample content.
        app(ContentRepository::class)->seed();
        app(ContentRepository::class)->draft();

        $this->builtinMedia();
        $this->admin();
    }

    /** Register the illustrations shipped in public/assets so editors can pick them. */
    private function builtinMedia(): void
    {
        $files = array_merge(
            ['therapy.webp', 'team.webp', 'story.webp', 'sanur.webp', 'kopi.webp'],
            array_map(fn ($n) => "space/{$n}.webp", ['waiting', 'session', 'consultation', 'entry', 'blooms', 'bowl', 'terrace', 'path']),
            ['space/preview.mp4'],
        );

        foreach ($files as $file) {
            $full = public_path("assets/{$file}");
            if (! is_file($full)) {
                continue;
            }
            $isVideo = str_ends_with($file, '.mp4');
            $size = $isVideo ? null : @getimagesize($full);
            Media::query()->firstOrCreate(['path' => "/assets/{$file}"], [
                'kind' => $isVideo ? 'video' : 'image',
                'source' => 'builtin',
                'original_name' => basename($file),
                'mime' => $isVideo ? 'video/mp4' : 'image/webp',
                'size' => filesize($full),
                'width' => $size[0] ?? null,
                'height' => $size[1] ?? null,
            ]);
        }
    }

    /** First admin. Set ADMIN_EMAIL / ADMIN_PASSWORD in .env, or a random password is printed once. */
    private function admin(): void
    {
        if (User::query()->where('role', User::ROLE_ADMIN)->exists()) {
            return;
        }

        $email = env('ADMIN_EMAIL', 'admin@mertasari.test');
        $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);

        User::query()->create([
            'name' => 'Admin Mertasari',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->command?->warn("Admin dibuat: {$email}  kata sandi: {$password}  (ganti setelah masuk)");
    }
}
