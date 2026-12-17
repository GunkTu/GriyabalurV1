<?php

namespace App\Filament\Resources\Media;

use App\Cms\CmsException;
use App\Cms\MediaService;
use App\Filament\Resources\Media\Pages\ManageMedia;
use App\Models\Media;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $modelLabel = 'berkas';

    protected static ?string $pluralModelLabel = 'Pustaka media';

    protected static ?string $navigationLabel = 'Pustaka media';

    protected static ?int $navigationSort = 20;

    public static function canCreate(): bool
    {
        return false; // uploads go through MediaService (header action)
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('alt_en')->label('Teks alternatif (English)')->maxLength(200),
            TextInput::make('alt_id')->label('Teks alternatif (Indonesia)')->maxLength(200),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                ImageColumn::make('path')
                    ->label('Pratinjau')
                    ->getStateUsing(fn (Media $m) => $m->kind === 'image' ? asset($m->path) : null)
                    ->imageHeight(56),
                TextColumn::make('original_name')->label('Nama')->searchable()->limit(40),
                TextColumn::make('kind')->label('Jenis')->badge()
                    ->formatStateUsing(fn (string $state) => ['video' => 'Video', 'pdf' => 'PDF'][$state] ?? 'Foto'),
                TextColumn::make('source')->label('Asal')
                    ->formatStateUsing(fn (string $state) => $state === 'builtin' ? 'Bawaan' : 'Unggahan'),
                TextColumn::make('size')->label('Ukuran')
                    ->formatStateUsing(fn ($state) => number_format($state / 1024, 0, ',', '.').' KB'),
                TextColumn::make('alt_id')->label('Alt (ID)')->limit(30)->placeholder('—'),
                TextColumn::make('created_at')->label('Diunggah')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('kind')->label('Jenis')->options(['image' => 'Foto', 'video' => 'Video', 'pdf' => 'PDF']),
            ])
            ->recordActions([
                EditAction::make()->label('Alt teks'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->before(function (DeleteAction $action, Media $record) {
                        if (MediaService::isReferenced($record)) {
                            Notification::make()->danger()
                                ->title('Berkas masih dipakai di draf atau versi tersimpan.')
                                ->body('Ganti dulu fotonya di editor, lalu hapus.')->send();
                            $action->cancel();
                        }
                    })
                    ->after(function (Media $record) {
                        if ($record->source !== 'builtin') {
                            @unlink(public_path($record->path));
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMedia::route('/')];
    }
}
