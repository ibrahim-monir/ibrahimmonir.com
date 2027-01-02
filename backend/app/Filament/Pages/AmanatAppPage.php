<?php

namespace App\Filament\Pages;

use App\Models\AmanatAppOpen;
use App\Models\AmanatDownload;
use App\Models\AmanatRelease;
use App\Models\AmanatVisit;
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
    protected static string|\UnitEnum|null $navigationGroup = 'Products';
    protected static ?int $navigationSort = 3;
    protected static ?string $slug = 'amanat-app';

    protected string $view = 'filament.pages.amanat-app-page';

    public array $data = [];

    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();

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

    /**
     * Live stats for the header card. Called on mount and then every
     * 30 seconds by wire:poll in the blade view, so download / iPhone
     * open counts and the live version update without a page reload.
     * Only $this->stats changes — the release form state is untouched.
     */
    public function refreshStats(): void
    {
        $latest = AmanatRelease::latestRelease();

        $visitsTotal = AmanatVisit::totalCount();
        $dlTotal = AmanatDownload::totalCount();

        $this->stats = [
            'version_name' => $latest?->version_name,
            'version_code' => $latest?->version_code,
            'dl_today' => AmanatDownload::todayCount(),
            'dl_total' => $dlTotal,
            'op_today' => AmanatAppOpen::todayCount(),
            'op_total' => AmanatAppOpen::totalCount(),
            'visit_today' => AmanatVisit::todayCount(),
            'visit_total' => $visitsTotal,
            'visit_unique_today' => AmanatVisit::todayUnique(),
            'visit_unique_total' => AmanatVisit::totalUnique(),
            'conversion' => $visitsTotal > 0 ? round($dlTotal / $visitsTotal * 100, 1) : 0,
            'days' => $this->dailySeries(30),
        ];
    }

    /**
     * Last $days days (Asia/Dhaka, newest first): landing visits,
     * unique visitors, APK downloads, iPhone/web opens, conversion %.
     */
    private function dailySeries(int $days): array
    {
        $today = now('Asia/Dhaka')->startOfDay();
        $from = $today->copy()->subDays($days - 1)->toDateString();

        $visits = AmanatVisit::query()->where('visit_date', '>=', $from)
            ->get()->keyBy(fn ($r) => $r->visit_date->toDateString());
        $downloads = AmanatDownload::query()->where('download_date', '>=', $from)
            ->get()->keyBy(fn ($r) => $r->download_date->toDateString());
        $opens = AmanatAppOpen::query()->where('open_date', '>=', $from)
            ->get()->keyBy(fn ($r) => $r->open_date->toDateString());

        $rows = [];
        for ($i = 0; $i < $days; $i++) {
            $date = $today->copy()->subDays($i);
            $key = $date->toDateString();
            $v = (int) ($visits[$key]->count ?? 0);
            $dl = (int) ($downloads[$key]->count ?? 0);
            $rows[] = [
                'date' => $date->format('d M'),
                'visits' => $v,
                'unique' => (int) ($visits[$key]->unique_count ?? 0),
                'downloads' => $dl,
                'opens' => (int) ($opens[$key]->count ?? 0),
                'conversion' => $v > 0 ? round($dl / $v * 100, 1) : 0,
            ];
        }

        return $rows;
    }

    public function form(Schema $schema): Schema
    {
        $history = AmanatRelease::query()->orderByDesc('version_code')->limit(20)->get()
            ->map(fn ($r) => '<tr><td style="padding:4px 12px 4px 0">v' . e($r->version_name) . '</td>'
                . '<td style="padding:4px 12px 4px 0">code ' . e($r->version_code) . '</td>'
                . '<td style="padding:4px 0">' . e(optional($r->released_at)->timezone('Asia/Dhaka')->format('d M Y, h:i A') ?? '') . '</td></tr>')
            ->implode('');

        return $schema
            ->statePath('data')
            ->components([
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
