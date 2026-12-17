<?php

namespace App\Filament\Resources\ContentRevisions\Pages;

use App\Filament\Resources\ContentRevisions\ContentRevisionResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListContentRevisions extends ListRecords
{
    protected static string $resource = ContentRevisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')->label('Buka editor')->icon('heroicon-o-pencil-square')->url('/edit'),
        ];
    }
}
