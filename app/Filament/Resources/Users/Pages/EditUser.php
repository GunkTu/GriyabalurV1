<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Exceptions\Halt;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    /** Never lock the site out of its last active admin (CMS-12). */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();
        $stillAdmin = ($data['role'] ?? $record->role) === User::ROLE_ADMIN && ($data['is_active'] ?? $record->is_active);

        if ($record->isAdmin() && ! $stillAdmin) {
            $others = User::query()
                ->where('role', User::ROLE_ADMIN)->where('is_active', true)
                ->whereKeyNot($record->getKey())->count();
            if ($others === 0) {
                Notification::make()->danger()
                    ->title('Admin aktif terakhir tidak bisa diturunkan atau dinonaktifkan.')
                    ->send();
                throw new Halt();
            }
        }

        return $data;
    }
}
