<?php

namespace App\Filament\Resources\ContentRevisions;

use App\Cms\CmsException;
use App\Cms\ContentRepository;
use App\Filament\Resources\ContentRevisions\Pages\ListContentRevisions;
use App\Models\ContentRevision;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Read-only history of published versions, with "restore as draft". */
class ContentRevisionResource extends Resource
{
    protected static ?string $model = ContentRevision::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $modelLabel = 'versi';

    protected static ?string $pluralModelLabel = 'Riwayat versi';

    protected static ?string $navigationLabel = 'Riwayat versi';

    protected static ?int $navigationSort = 10;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->whereIn('status', [ContentRevision::PUBLISHED, ContentRevision::ARCHIVED]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('version', 'desc')
            ->columns([
                TextColumn::make('version')->label('Versi')->prefix('v')->sortable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn (string $state) => $state === ContentRevision::PUBLISHED ? 'Sedang tayang' : 'Arsip')
                    ->color(fn (string $state) => $state === ContentRevision::PUBLISHED ? 'success' : 'gray'),
                TextColumn::make('note')->label('Catatan')->placeholder('—')->wrap(),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y H:i')->sortable(),
            ])
            ->recordActions([
                Action::make('restore')
                    ->label('Pulihkan sebagai draf')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->visible(fn () => auth()->user()?->isAdmin())
                    ->requiresConfirmation()
                    ->modalHeading('Pulihkan versi ini?')
                    ->modalDescription('Isi versi ini disalin ke draf menggantikan draf saat ini. Versi yang tayang tidak berubah sampai Anda menerbitkan.')
                    ->action(function (ContentRevision $record) {
                        try {
                            app(ContentRepository::class)->restore($record, auth()->user());
                            Notification::make()->success()->title('Versi '.$record->version.' dipulihkan sebagai draf.')->send();
                        } catch (CmsException $e) {
                            Notification::make()->danger()->title($e->getMessage())->send();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ListContentRevisions::route('/')];
    }
}
