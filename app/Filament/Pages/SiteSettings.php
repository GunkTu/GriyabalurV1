<?php

namespace App\Filament\Pages;

use App\Cms\ContentRepository;
use App\Models\ContentLog;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Site-wide facts that are not a visible block on the page: contact details,
 * search-engine text, WhatsApp message drafts. Saved into the DRAFT; nothing
 * changes for visitors until someone publishes.
 */
class SiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Pengelolaan';

    protected static ?string $navigationLabel = 'Pengaturan situs';

    protected static ?string $title = 'Pengaturan situs';

    protected static ?string $slug = 'site-settings';

    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.pages.form-page';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $doc = app(ContentRepository::class)->draft()->data;
        $this->form->fill([
            'site' => $doc['site'] ?? [],
            'topics' => $doc['topics'] ?? [],
            'indexable' => (bool) Setting::read('site.indexable', false),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $pair = fn (string $path, string $label, bool $area = false, int $max = 300) => [
            ($area ? Textarea::make("$path.en")->rows(3) : TextInput::make("$path.en"))
                ->label("$label (English)")->required()->maxLength($max),
            ($area ? Textarea::make("$path.id")->rows(3) : TextInput::make("$path.id"))
                ->label("$label (Indonesia)")->required()->maxLength($max),
        ];

        $topics = [];
        foreach (array_keys(app(ContentRepository::class)->draft()->data['topics'] ?? []) as $key) {
            $topics[] = Section::make(ucfirst($key))->collapsed()->columns(2)->schema([
                ...$pair("topics.$key.title", 'Judul pilihan', false, 80),
                ...$pair("topics.$key.draft", 'Isi pesan WhatsApp (gunakan {name} untuk nama tim)', true, 900),
            ]);
        }

        return $schema->statePath('data')->components([
            Section::make('Identitas & kontak')
                ->description('Tampil di header, footer, dan bagian Kunjungi. Pastikan sudah benar sebelum menyalakan "Kontak terverifikasi".')
                ->columns(2)
                ->schema([
                    TextInput::make('site.name')->label('Nama tempat')->required()->maxLength(120),
                    TextInput::make('site.brand_top')->label('Merek baris atas')->required()->maxLength(60),
                    TextInput::make('site.brand_sub')->label('Merek baris bawah')->required()->maxLength(60),
                    TextInput::make('site.address')->label('Alamat')->required()->maxLength(200),
                    TextInput::make('site.phone_display')->label('Telepon (tampilan)')->required()->maxLength(40),
                    TextInput::make('site.phone_tel')->label('Telepon (tautan)')->required()->regex('/^\+?[0-9]{6,16}$/')
                        ->helperText('Hanya angka, boleh diawali +. Contoh: +628191009960'),
                    TextInput::make('site.whatsapp')->label('Nomor WhatsApp')->required()->regex('/^[0-9]{8,16}$/')
                        ->helperText('Angka saja dengan kode negara, tanpa + atau spasi. Contoh: 628191009960'),
                    TextInput::make('site.maps_url')->label('Tautan Google Maps')->url()->required()->maxLength(500),
                    Toggle::make('site.contact_verified')
                        ->label('Kontak sudah diverifikasi')
                        ->helperText('Selama mati, tombol WhatsApp dan Maps di situs tetap nonaktif.')
                        ->columnSpanFull(),
                ]),
            Section::make('Mesin pencari (SEO)')
                ->columns(2)
                ->schema([
                    ...$pair('site.seo.title', 'Judul', false, 70),
                    ...$pair('site.seo.description', 'Deskripsi', true, 170),
                    Toggle::make('indexable')
                        ->label('Izinkan mesin pencari mengindeks situs')
                        ->helperText('Matikan selama situs belum siap. Hanya admin yang bisa mengubahnya.')
                        ->visible(fn () => auth()->user()?->isAdmin())
                        ->columnSpanFull(),
                ]),
            Section::make('Pilihan pesan WhatsApp')
                ->description('Draf pesan yang muncul saat pengunjung memilih topik.')
                ->schema($topics),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan ke draf')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        app(ContentRepository::class)->change(function (array $doc) use ($state) {
            $doc['site'] = array_replace_recursive($doc['site'] ?? [], $state['site'] ?? []);
            foreach ($state['topics'] ?? [] as $key => $topic) {
                if (isset($doc['topics'][$key])) {
                    $doc['topics'][$key] = array_replace_recursive($doc['topics'][$key], $topic);
                }
            }

            return [
                'doc' => $doc,
                'action' => 'settings',
                'target' => 'site',
                'summary' => 'Mengubah pengaturan situs',
            ];
        }, auth()->user());

        if (auth()->user()?->isAdmin() && array_key_exists('indexable', $state)) {
            $old = (bool) Setting::read('site.indexable', false);
            Setting::write('site.indexable', (bool) $state['indexable']);
            if ($old !== (bool) $state['indexable']) {
                ContentLog::record(auth()->user(), 'settings', 'indexable', $state['indexable'] ? 'Mengizinkan mesin pencari' : 'Memblokir mesin pencari');
            }
        }

        Notification::make()->success()
            ->title('Tersimpan di draf.')
            ->body('Buka editor lalu tekan Terbitkan agar tampil di situs.')
            ->send();
    }
}
