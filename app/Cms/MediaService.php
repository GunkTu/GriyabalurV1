<?php

namespace App\Cms;

use App\Models\Media;
use App\Models\User;
use finfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Validates and stores uploads (design/framework "Media").
 *
 * Type, size and content are checked on the server. Photos are re-encoded to
 * WebP (max 2000 px on the long edge), which also drops any metadata or
 * hidden payload in the original. The untouched original stays on the private
 * disk. Files get random names; public files live in public/uploads.
 */
class MediaService
{
    public const MAX_IMAGE_BYTES = 10 * 1024 * 1024;

    public const MAX_VIDEO_BYTES = 60 * 1024 * 1024;

    public const MAX_PDF_BYTES = 25 * 1024 * 1024;

    public const MAX_EDGE = 2000;

    public function store(UploadedFile $file, ?User $user): Media
    {
        if (! $file->isValid()) {
            throw new CmsException('Unggahan gagal. Periksa ukuran berkas (batas server: '.ini_get('upload_max_filesize').').');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file->getRealPath());

        return match (true) {
            in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true) => $this->image($file, $mime, $user),
            $mime === 'video/mp4' => $this->video($file, $user),
            $mime === 'application/pdf' => $this->pdf($file, $user),
            default => throw new CmsException('Jenis berkas tidak didukung. Gunakan JPG, PNG, WebP, video MP4, atau PDF.'),
        };
    }

    private function image(UploadedFile $file, string $mime, ?User $user): Media
    {
        if ($file->getSize() > self::MAX_IMAGE_BYTES) {
            throw new CmsException('Foto terlalu besar (maksimal 10 MB).');
        }

        $info = @getimagesize($file->getRealPath());
        $source = $info ? @imagecreatefromstring((string) file_get_contents($file->getRealPath())) : false;
        if (! $info || ! $source) {
            throw new CmsException('Berkas bukan gambar yang valid.');
        }

        $source = $this->orient($source, $file->getRealPath(), $mime);
        [$width, $height] = [imagesx($source), imagesy($source)];

        $scale = min(1, self::MAX_EDGE / max($width, $height));
        if ($scale < 1) {
            $source = imagescale($source, (int) round($width * $scale), (int) round($height * $scale));
            [$width, $height] = [imagesx($source), imagesy($source)];
        }

        imagepalettetotruecolor($source);
        imagealphablending($source, false);
        imagesavealpha($source, true);

        $name = (string) Str::uuid();
        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        if (! imagewebp($source, $dir.DIRECTORY_SEPARATOR.$name.'.webp', 85)) {
            throw new CmsException('Foto tidak dapat diproses.');
        }
        $size = filesize($dir.DIRECTORY_SEPARATOR.$name.'.webp');

        Storage::disk('local')->putFileAs('originals', $file, $name.'.'.($file->extension() ?: 'bin'));

        return Media::create([
            'kind' => 'image',
            'source' => 'upload',
            'path' => '/uploads/'.$name.'.webp',
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'mime' => 'image/webp',
            'size' => $size,
            'width' => $width,
            'height' => $height,
            'user_id' => $user?->id,
        ]);
    }

    private function pdf(UploadedFile $file, ?User $user): Media
    {
        if ($file->getSize() > self::MAX_PDF_BYTES) {
            throw new CmsException('PDF terlalu besar (maksimal 25 MB).');
        }

        // finfo already said PDF; also require the real header, and refuse files that
        // carry scripts or launch actions, since this file is served from our own domain.
        $path = $file->getRealPath();
        $handle = fopen($path, 'rb');
        $head = $handle ? (string) fread($handle, 1024) : '';
        if ($handle) {
            fclose($handle);
        }
        if (! str_contains($head, '%PDF-')) {
            throw new CmsException('Berkas ini bukan PDF yang valid.');
        }
        $body = (string) file_get_contents($path);
        if (preg_match('#/(JavaScript|Launch)\b#', $body)) {
            throw new CmsException('PDF yang berisi skrip atau aksi otomatis tidak diizinkan. Ekspor ulang PDF-nya tanpa fitur itu.');
        }
        unset($body);

        $name = (string) Str::uuid().'.pdf';
        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file->move($dir, $name);

        return Media::create([
            'kind' => 'pdf',
            'source' => 'upload',
            'path' => '/uploads/'.$name,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'mime' => 'application/pdf',
            'size' => filesize($dir.DIRECTORY_SEPARATOR.$name),
            'user_id' => $user?->id,
        ]);
    }

    private function video(UploadedFile $file, ?User $user): Media
    {
        if ($file->getSize() > self::MAX_VIDEO_BYTES) {
            throw new CmsException('Video terlalu besar (maksimal 60 MB).');
        }

        $name = (string) Str::uuid().'.mp4';
        $dir = public_path('uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $file->move($dir, $name);

        return Media::create([
            'kind' => 'video',
            'source' => 'upload',
            'path' => '/uploads/'.$name,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'mime' => 'video/mp4',
            'size' => filesize($dir.DIRECTORY_SEPARATOR.$name),
            'user_id' => $user?->id,
        ]);
    }

    /** Phones store rotation in EXIF. Apply it so the photo is not sideways. */
    private function orient(\GdImage $image, string $path, string $mime): \GdImage
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }
        $exif = @exif_read_data($path);
        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $angle ? (imagerotate($image, $angle, 0) ?: $image) : $image;
    }

    /** Shape the editor and DocumentEditor use. */
    public static function describe(Media $m): array
    {
        return [
            'id' => $m->id,
            'kind' => $m->kind,
            'src' => $m->path,
            'width' => $m->width,
            'height' => $m->height,
            'name' => $m->original_name,
            'size' => $m->size,
            'alt_en' => $m->alt_en,
            'alt_id' => $m->alt_id,
            'source' => $m->source,
        ];
    }

    /** Is this file still used by the draft or any saved version? */
    public static function isReferenced(Media $m): bool
    {
        return \App\Models\ContentRevision::query()
            ->where('data', 'like', '%'.str_replace('/', '\\\\/', $m->path).'%')
            ->orWhere('data', 'like', '%'.$m->path.'%')
            ->exists();
    }
}
