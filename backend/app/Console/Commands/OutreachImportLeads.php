<?php

namespace App\Console\Commands;

use App\Services\OutreachImporter;
use Illuminate\Console\Command;

class OutreachImportLeads extends Command
{
    protected $signature = 'outreach:import-leads {path : Path to the leads CSV file}';

    protected $description = 'Import outreach leads from CSV (dedupe by email, skip suppressed)';

    public function handle(OutreachImporter $importer): int
    {
        $path = $this->argument('path');

        if (! is_file($path)) {
            $this->error("CSV file not found: {$path}");
            return self::FAILURE;
        }

        $counts = $importer->importFromPath($path);

        $this->info(sprintf(
            'Imported %d of %d rows (%d duplicates, %d suppressed, %d invalid).',
            $counts['imported'], $counts['total'], $counts['duplicates'],
            $counts['suppressed'], $counts['invalid'],
        ));

        return self::SUCCESS;
    }
}
