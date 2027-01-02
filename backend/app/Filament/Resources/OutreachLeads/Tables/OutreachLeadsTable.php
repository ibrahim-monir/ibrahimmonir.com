<?php

namespace App\Filament\Resources\OutreachLeads\Tables;

use App\Jobs\SendOutreachMessage;
use App\Models\OutreachLead;
use App\Models\OutreachMessage;
use App\Models\OutreachTemplate;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Log;

class OutreachLeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('business_name')->searchable()->sortable()->limit(32)->weight('bold')
                    ->url(fn (OutreachLead $record) => '/admin/outreach-leads/' . $record->id),
                TextColumn::make('city')->label('District / City')->searchable()->sortable()->placeholder('—'),
                TextColumn::make('country')->badge()->sortable()->toggleable(),
                TextColumn::make('niche')->searchable()->toggleable(),
                TextColumn::make('website_status')->label('Website')->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'none' => 'danger',
                        'outdated', 'slow', 'no_ecommerce' => 'warning',
                        'ok' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('email')->searchable()->copyable()->limit(30),
                TextColumn::make('suggested_service')->label('Service')->badge()->toggleable(),
                TextColumn::make('priority')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'high' => 'danger', 'medium' => 'warning', default => 'gray',
                    })->sortable(),
                TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'new' => 'gray',
                        'contacted' => 'info',
                        'replied', 'meeting', 'proposal_sent' => 'warning',
                        'won' => 'success',
                        'lost', 'unsubscribed', 'bounced' => 'danger',
                        default => 'gray',
                    })->sortable(),
                TextColumn::make('last_contacted_at')->label('Last contacted')
                    ->dateTime('d M Y')->sortable()->placeholder('—'),
                TextColumn::make('next_followup_at')->label('Follow-up')
                    ->dateTime('d M Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('score')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('country')
                    ->options(fn () => OutreachLead::query()->whereNotNull('country')
                        ->distinct()->orderBy('country')->pluck('country', 'country')),
                SelectFilter::make('status')
                    ->options(array_combine(OutreachLead::STATUSES, OutreachLead::STATUSES)),
                SelectFilter::make('priority')
                    ->options(['high' => 'High', 'medium' => 'Medium', 'low' => 'Low']),
                SelectFilter::make('city')
                    ->label('District / City')
                    ->options(fn () => OutreachLead::query()->whereNotNull('city')
                        ->distinct()->orderBy('city')->pluck('city', 'city')),
                SelectFilter::make('website_status')
                    ->label('Website status')
                    ->options(['none' => 'No website', 'outdated' => 'Outdated', 'slow' => 'Slow', 'no_ecommerce' => 'No e-commerce', 'ok' => 'OK']),
                Filter::make('score')
                    ->form([
                        TextInput::make('min')->label('Score min')->numeric(),
                        TextInput::make('max')->label('Score max')->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['min'] ?? null, fn ($q, $v) => $q->where('score', '>=', (int) $v))
                        ->when($data['max'] ?? null, fn ($q, $v) => $q->where('score', '<=', (int) $v))),
                SelectFilter::make('niche')
                    ->options(fn () => OutreachLead::query()->whereNotNull('niche')
                        ->distinct()->orderBy('niche')->pluck('niche', 'niche')),
            ])
            ->recordActions([
                Action::make('sendProposal')
                    ->label('Send proposal')
                    ->icon(Heroicon::OutlinedEnvelope)
                    ->color('success')
                    ->form([self::templateSelect()])
                    ->action(function (OutreachLead $record, array $data): void {
                        self::queueSends(collect([$record]), (int) $data['template_id']);
                    }),
                ViewAction::make()->label('Details'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('sendProposalBulk')
                        ->label('Send proposal')
                        ->icon(Heroicon::OutlinedEnvelope)
                        ->color('success')
                        ->form([self::templateSelect()])
                        ->action(function (Collection $records, array $data): void {
                            self::queueSends($records, (int) $data['template_id']);
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function templateSelect(): Select
    {
        return Select::make('template_id')
            ->label('Template')
            ->options(fn () => OutreachTemplate::where('is_active', true)
                ->orderBy('language')->orderBy('name')
                ->pluck('name', 'id'))
            ->required()
            ->helperText(fn () => 'Daily cap: ' . OutreachMessage::dailyCap()
                . ', ' . OutreachMessage::sentTodayCount() . ' sent today, '
                . OutreachMessage::remainingToday() . ' remaining.');
    }

    /** Queue sends up to today's remaining cap; report what was skipped. */
    private static function queueSends(SupportCollection $leads, int $templateId): void
    {
        try {
            $remaining = OutreachMessage::remainingToday();
            $contactable = $leads->reject(
                fn (OutreachLead $lead) => $lead->isSuppressed()
                    || in_array($lead->status, ['unsubscribed', 'bounced'], true)
            );
        } catch (\Throwable $e) {
            Log::error('Outreach queueSends pre-check failed', ['exception' => $e]);
            Notification::make()->title('Send failed')
                ->body(get_class($e) . ': ' . $e->getMessage())->danger()->send();
            return;
        }
        $template = OutreachTemplate::find($templateId);
        $queued = 0; $errors = [];
        foreach ($contactable->take($remaining) as $lead) {
            $message = OutreachMessage::create([
                'lead_id' => $lead->id, 'template_id' => $templateId,
                'subject' => $template?->subject ?? '', 'status' => 'queued',
            ]);
            try {
                SendOutreachMessage::dispatch($lead->id, $templateId, null, $message->id)
                    ->onConnection('database');
                $queued++;
            } catch (\Throwable $e) {
                Log::error('Outreach dispatch failed', ['lead_id' => $lead->id, 'message_id' => $message->id, 'exception' => $e]);
                $message->update(['status' => 'failed', 'error' => 'dispatch: ' . get_class($e) . ': ' . $e->getMessage()]);
                $errors[] = get_class($e) . ': ' . $e->getMessage();
            }
        }
        $skipped = $leads->count() - $queued;
        $notification = Notification::make()->title("Queued {$queued} proposal email(s)")
            ->body($errors !== [] ? 'Queue error: ' . $errors[0]
                : ($skipped > 0 ? "{$skipped} skipped (suppressed/unsubscribed or daily cap of " . OutreachMessage::dailyCap() . ' reached).'
                    : 'They will send via the queue within a minute.'));
        ($errors !== [] ? $notification->danger() : $notification->success())->send();
    }
}
