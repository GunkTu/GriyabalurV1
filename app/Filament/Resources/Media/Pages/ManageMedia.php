<?php

namespace App\Filament\Resources\Media\Pages;

use App\Cms\CmsException;
use App\Cms\MediaService;
use App\Filament\Resources\Media\MediaResource;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ManageMedia extends ManageRecords
{
    protected static string $resource = MediaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('upload')
                ->label('Unggah')
                ->icon('heroicon-o-arrow-up-tray')
                ->schema([
                    FileUpload::make('file')
                        ->label('Foto (JPG/PNG/WebP), video MP4, atau PDF')
                        ->disk('local')
                        ->directory('tmp-uploads')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'application/pdf'])
                        ->maxSize(60 * 1024)
                        ->required(),
                ])
                ->action(function (array $data) {
                    $path = Storage::disk('local')->path($data['file']);
                    try {
                        $upload = new UploadedFile($path, basename($path), null, null, true);
                        app(MediaService::class)->store($upload, auth()->user());
                        Notification::make()->success()->title('Berkas diunggah.')->send();
                    } catch (CmsException $e) {
                        Notification::make()->danger()->title($e->getMessage())->send();
                    } finally {
                        @unlink($path);
                    }
                }),
        ];
    }
}
