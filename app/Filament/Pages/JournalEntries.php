<?php

namespace App\Filament\Pages;

use App\Cms\CmsException;
use App\Cms\ContentRepository;
use App\Cms\Doc;
use App\Cms\MediaService;
use App\Models\Media;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use UnitEnum;

/**
 * Journal entries with their PDFs. Saves into the DRAFT like the on-page editor does;
 * visitors only see the result after "Terbitkan".
 */
class JournalEntries extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?string $navigationLabel = 'Jurnal & PDF';

    protected static ?string $title = 'Jurnal & PDF';

    protected static ?string $slug = 'journal';

    protected static ?int $navigationSort = 15;

    protected string $view = 'filament.pages.form-page';

    public ?array $data = [];

    public function mount(): void
    {
        $items = app(ContentRepository::class)->draft()->data['research']['items'] ?? [];

        $this->form->fill(['items' => array_map(fn (array $item) => [
            'id' => $item['id'],
            'hidden' => (bool) ($item['hidden'] ?? false),
            'title_id' => $item['title']['id'] ?? '',
            'title_en' => $item['title']['en'] ?? '',
            'meta_id' => $item['meta']['id'] ?? '',
            'meta_en' => $item['meta']['en'] ?? '',
            'pdf_media_id' => $item['pdf']['media_id'] ?? null,
        ], $items)]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Repeater::make('items')
                ->label('Entri jurnal')
                ->helperText('Urutkan dengan menyeret. Entri tanpa PDF tampil sebagai contoh. Perubahan masuk ke draf; tekan Terbitkan di editor agar tampil di situs.')
                ->addActionLabel('Tambah entri')
                ->reorderableWithButtons()
                ->collapsible()
                ->itemLabel(fn (array $state): ?string => ($state['title_id'] ?? '') ?: ($state['title_en'] ?? '') ?: 'Entri baru')
                ->defaultItems(0)
                ->columns(2)
                ->schema([
                    Hidden::make('id'),
                    TextInput::make('title_id')->label('Judul (Indonesia)')->required()->maxLength(160),
                    TextInput::make('title_en')->label('Judul (English)')->maxLength(160)
                        ->helperText('Kosongkan untuk memakai judul Indonesia.'),
                    TextInput::make('meta_id')->label('Penulis · Jurnal · Tahun (Indonesia)')->maxLength(200),
                    TextInput::make('meta_en')->label('Penulis · Jurnal · Tahun (English)')->maxLength(200),
                    Select::make('pdf_media_id')
                        ->label('PDF dari pustaka')
                        ->options(fn () => Media::query()->where('kind', 'pdf')->latest('id')->pluck('original_name', 'id')->all())
                        ->searchable()
                        ->native(false)
                        ->placeholder('Tanpa PDF')
                        ->helperText('Pilih PDF yang sudah diunggah, atau unggah yang baru di sebelah.'),
                    FileUpload::make('pdf_upload')
                        ->label('Unggah PDF baru')
                        ->disk('local')
                        ->directory('tmp-uploads')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(25 * 1024)
                        ->helperText('Maksimal 25 MB. Menggantikan pilihan di sebelah kiri.'),
                    Toggle::make('hidden')->label('Sembunyikan dari pengunjung')->columnSpanFull(),
                ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan ke draf')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $media = app(MediaService::class);
        $rows = [];

        try {
            foreach ($state['items'] ?? [] as $row) {
                $pdf = null;
                if (! empty($row['pdf_upload'])) {
                    $upload = Storage::disk('local')->path(is_array($row['pdf_upload']) ? reset($row['pdf_upload']) : $row['pdf_upload']);
                    try {
                        $file = $media->store(new UploadedFile($upload, basename($upload), null, null, true), auth()->user());
                    } finally {
                        @unlink($upload);
                    }
                    $pdf = $file;
                } elseif (! empty($row['pdf_media_id'])) {
                    $pdf = Media::query()->where('kind', 'pdf')->find($row['pdf_media_id']);
                }
                $rows[] = [$row, $pdf];
            }
        } catch (CmsException $e) {
            Notification::make()->danger()->title($e->getMessage())->send();

            return;
        }

        app(ContentRepository::class)->change(function (array $doc) use ($rows) {
            $existing = [];
            foreach ($doc['research']['items'] ?? [] as $item) {
                $existing[$item['id']] = $item;
            }

            $items = [];
            foreach ($rows as [$row, $pdf]) {
                $item = $existing[$row['id'] ?? ''] ?? ['id' => Doc::newId('journal')];
                $pair = function (string $id, string $en, string $label) {
                    $id = trim($id);
                    $en = trim($en);

                    return ['id' => $id !== '' ? $id : $en, 'en' => $en !== '' ? $en : $id];
                };
                $item['hidden'] = (bool) ($row['hidden'] ?? false);
                $item['title'] = $pair((string) $row['title_id'], (string) $row['title_en'], 'Judul');
                $meta = $pair((string) ($row['meta_id'] ?? ''), (string) ($row['meta_en'] ?? ''), 'Keterangan');
                $item['meta'] = $meta['id'] === '' ? ['en' => 'Authors · Journal · Year', 'id' => 'Penulis · Jurnal · Tahun'] : $meta;
                $item['pdf'] = $pdf ? [
                    'media_id' => $pdf->id,
                    'src' => $pdf->path,
                    'name' => $pdf->original_name,
                    'size' => (int) $pdf->size,
                ] : null;
                $items[] = $item;
            }
            $doc['research']['items'] = $items;

            return [
                'doc' => $doc,
                'action' => 'edit',
                'target' => 'research.items',
                'summary' => 'Mengubah entri jurnal ('.count($items).' entri)',
            ];
        }, auth()->user());

        Notification::make()->success()
            ->title('Tersimpan di draf.')
            ->body('Buka editor lalu tekan Terbitkan agar tampil di situs.')
            ->send();

        $this->mount();
    }
}
