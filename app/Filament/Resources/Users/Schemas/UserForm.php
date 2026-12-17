<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(190)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Kata sandi')
                    ->password()
                    ->revealable()
                    ->minLength(10)
                    ->maxLength(100)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Minimal 10 karakter. Kosongkan saat mengubah jika tidak ingin mengganti.'),
                Select::make('role')
                    ->label('Peran')
                    ->options(User::ROLES)
                    ->default(User::ROLE_EDITOR)
                    ->required()
                    ->native(false)
                    ->helperText('Admin: semua akses, termasuk menerbitkan dan pemeliharaan. Editor: mengedit draf saja.'),
                Toggle::make('is_active')
                    ->label('Akun aktif')
                    ->default(true),
            ]);
    }
}
