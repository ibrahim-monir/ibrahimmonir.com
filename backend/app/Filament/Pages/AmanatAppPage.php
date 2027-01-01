<?php

namespace App\Filament\Pages;

use App\Models\AmanatAppOpen;
use App\Models\AmanatDownload;
use App\Models\AmanatRelease;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class AmanatAppPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-device-phone-mobile';
    protected static ?string $navigationLabel = 'আমানত App';
    protected static ?string $title = 'আমানত App — Update Release';
    protected static string|\UnitEnum|null $navigationGroup = 'আমানত';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'amanat-app';

    protected string $view = 'filament.pages.amanat-app-page';

    public array $data = [];

    public function mount(): void
    {
        $latest = AmanatRelease::latestRelease();

        $this->form->fill([
            'version_name' => '',
            'version_code' => $latest ? $latest->version_code + 1 : 10,
            'changelog_bn' => '',
            'changelog_en' => '',
            'download_url' => 'https://ibrahimmonir.com/amanat',
            'apk_path' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $latest = AmanatRelease::latestRelease();
        $dlTotal = AmanatDownload::totalCount();
        $dlToday = AmanatDownload::todayCount();
        $opTotal = AmanatAppOpen::totalCount();
        $opToday = AmanatAppOpen::todayCount();

        $history = AmanatRelease::query()->orderByDesc('version_code')->limit(20)->get()
            ->map(fn ($r) => '<tr><td style="padding:4px 12px 4px 0">v' . e($r->version_name) . '</td>'
                . '<td style="padding:4px 12px 4px 0">code ' . e($r->version_code) . '</td>'
                . '<td style="padding:4px 0">' . e(optional($r->released_at)->timezone('Asia/Dhaka')->format('d M Y, h:i A') ?? '') . '</td></tr>')
            ->implode('');

        return $schema
            ->statePath('data')
            ->components([
                Section::make('এখন Live আছে')->schema([
                    Placeholder::make('current')
                        ->hiddenLabel()
                        ->content(new HtmlString(
                            '<div style="font-size:20px;font-weight:700">আমানত v' . e($latest?->version_name ?? '—')
                            . ' <span style="font-size:14px;font-weight:400">(versionCode ' . e($latest?->version_code ?? '—') . ')</span></div>'
                            . '<div style="margin-top:8px">📥 APK Download: আজ <b>' . $dlToday . '</b> · মোট <b>' . $dlTotal . '</b>'
                            . ' &nbsp;|&nbsp; 📱 iPhone/Web ব্যবহার: আজ <b>' . $opToday . '</b> · মোট <b>' . $opTotal . '</b></div>'
                        )),
                ]),

                Section::make('নতুন Update Release করো')
                    ->description('Version, changelog আর নতুন APK দিয়ে নিচের বড় বাটনে চাপ দিলেই user-দের অ্যাপে update দেখাবে।')
                    ->schema([
                        TextInput::make('version_name')
                            ->label('Version Name (যেমন 3.5)')
                            ->required()
                            ->maxLength(20),
                        TextInput::make('version_code')
                            ->label('Version Code (আগের চেয়ে বড় হতে হবে)')
                            ->numeric()
                            ->required()
                            ->minValue(1),
                        Textarea::make('changelog_bn')
                            ->label('কী নতুন? (বাংলা changelog)')
                            ->rows(4)
                            ->columnSpanFull(),
                        Textarea::make('changelog_en')
                            ->label('What\'s new? (English changelog, optional)')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('download_url')
                            ->label('Download URL')
                            ->url()
                            ->default('https://ibrahimmonir.com/amanat')
                            ->columnSpanFull(),
                        FileUpload::make('apk_path')
                            ->label('নতুন APK file (optional — না দিলে আগের APK-ই download হবে)')
                            ->disk('public')
                            ->directory('amanat/releases')
                            ->acceptedFileTypes(['application/vnd.android.package-archive', 'application/octet-stream', 'application/zip'])
                            ->maxSize(51200)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Release History')->schema([
                    Placeholder::make('history')
                        ->hiddenLabel()
                        ->content(new HtmlString('<table>' . $history . '</table>')),
                ]),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('release')
                ->label('🚀 Update Release করো')
                ->color('success')
                ->size('lg')
                ->requiresConfirmation()
                ->modalHeading('Update release নিশ্চিত করো')
                ->modalDescription(fn () => 'Version v' . ($this->data['version_name'] ?? '?')
                    . ' (code ' . ($this->data['version_code'] ?? '?') . ') live হয়ে যাবে। '
                    . 'সব user-এর অ্যাপে update notification যাবে।')
                ->modalSubmitActionLabel('হ্যাঁ, Release করো')
                ->action('release'),
        ];
    }

    public function release(): void
    {
        $state = $this->form->getState();
        $latest = AmanatRelease::latestRelease();
        $code = (int) $state['version_code'];

        if ($latest && $code <= $latest->version_code) {
            Notification::make()
                ->danger()
                ->title('Version Code ভুল!')
                ->body('নতুন Version Code আগের (' . $latest->version_code . ') চেয়ে বড় হতে হবে।')
                ->send();

            return;
        }

        $apk = $state['apk_path'] ?? null;
        if (is_array($apk)) {
            $apk = array_values($apk)[0] ?? null;
        }

        AmanatRelease::create([
            'version_name' => $state['version_name'],
            'version_code' => $code,
            'changelog_bn' => $state['changelog_bn'] ?? null,
            'changelog_en' => $state['changelog_en'] ?? null,
            'download_url' => $state['download_url'] ?: 'https://ibrahimmonir.com/amanat',
            'apk_path' => $apk ?: ($latest?->apk_path),
            'released_at' => now(),
            'created_by' => Auth::id(),
        ]);

        Notification::make()
            ->success()
            ->title('🎉 Update Release হয়ে গেছে!')
            ->body('আমানত v' . $state['version_name'] . ' এখন live। User-রা অ্যাপ খুললেই update দেখবে।')
            ->send();

        $this->mount();
    }
}
