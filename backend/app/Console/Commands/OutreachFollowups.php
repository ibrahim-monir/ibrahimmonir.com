<?php

namespace App\Console\Commands;

use App\Models\OutreachLead;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Phase A stub: report leads whose follow-up is due. Automatic follow-up
 * sending arrives in Phase B; for now Monir sends from the Filament table.
 */
class OutreachFollowups extends Command
{
    protected $signature = 'outreach:followups';

    protected $description = 'List outreach leads with a follow-up due (Phase A: report only)';

    public function handle(): int
    {
        $due = OutreachLead::followupDue()->contactable()->orderBy('next_followup_at')->get();

        foreach ($due as $lead) {
            $this->line(sprintf(
                '#%d %s <%s> — last contacted %s',
                $lead->id, $lead->business_name, $lead->email,
                $lead->last_contacted_at?->toDateString() ?? 'never',
            ));
        }

        $this->info("{$due->count()} follow-up(s) due.");
        Log::info('outreach:followups', ['due' => $due->count(), 'lead_ids' => $due->pluck('id')->all()]);

        return self::SUCCESS;
    }
}
