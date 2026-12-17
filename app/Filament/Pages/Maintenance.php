<?php

namespace App\Filament\Pages;

use App\Models\ContentLog;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** Admin only. While on, visitors get a 503 page; signed-in editors still see the site. */
class Maintenance extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Pengelolaan';

    protected static ?string $navigationLabel = 'Mode pemeliharaan';

    protected static ?string $title = 'Mode pemeliharaan';

    protected static ?string $slug = 'maintenance';

    protected static ?int $navigationSort = 20;

    protected string $view = 'filament.pages.form-page';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill([
            'enabled' => (bool) Setting::read('maintenance.enabled', false),
            'message' => Setting::read('maintenance.message', [
                'en' => 'We are updating the site. Please check back soon.',
                'id' => 'Kami sedang memperbarui situs. Silakan kembali sebentar lagi.',
            ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Tampilan untuk pengunjung')
                ->description('Saat aktif, pengunjung melihat halaman pemeliharaan (kode 503). Anda dan editor yang sudah masuk tetap melihat situs normal, dan /admin serta /edit tidak pernah ditutup.')
                ->schema([
                    Toggle::make('enabled')->label('Aktifkan mode pemeliharaan'),
                    Textarea::make('message.en')->label('Pesan (English)')->rows(2)->required()->maxLength(300),
                    Textarea::make('message.id')->label('Pesan (Indonesia)')->rows(2)->required()->maxLength(300),
                ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $was = (bool) Setting::read('maintenance.enabled', false);

        Setting::write('maintenance.message', $state['message']);
        Setting::write('maintenance.enabled', (bool) $state['enabled']);

        if ($was !== (bool) $state['enabled']) {
            ContentLog::record(auth()->user(), 'settings', 'maintenance', $state['enabled'] ? 'Mengaktifkan mode pemeliharaan' : 'Menonaktifkan mode pemeliharaan');
        }

        Notification::make()->success()->title($state['enabled'] ? 'Mode pemeliharaan aktif.' : 'Situs kembali tayang.')->send();
    }
}
