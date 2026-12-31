<?php

namespace App\Services;

use App\Models\OutreachLead;
use App\Models\OutreachSuppression;
use Illuminate\Support\Str;

/**
 * CSV lead import shared by the Filament action and outreach:import-leads.
 * Dedupes by email, skips suppressed addresses, never overwrites existing leads.
 *
 * Expected header row (order flexible, extra columns ignored):
 * business_name,niche,country,city,website,website_status,email,
 * email_source_url,phone_whatsapp,social_url,relevance_note,
 * suggested_service,priority,score,notes
 */
class OutreachImporter
{
    private const FIELDS = [
        'business_name', 'niche', 'country', 'city', 'website', 'website_status',
        'email', 'email_source_url', 'phone_whatsapp', 'social_url',
        'relevance_note', 'suggested_service', 'priority', 'score', 'notes',
    ];

    /** @return array{total:int, imported:int, duplicates:int, suppressed:int, invalid:int} */
    public function importFromPath(string $path): array
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            throw new \RuntimeException("Cannot open CSV file: {$path}");
        }

        try {
            return $this->importFromStream($handle);
        } finally {
            fclose($handle);
        }
    }

    /** @param resource $handle */
    public function importFromStream($handle): array
    {
        $counts = ['total' => 0, 'imported' => 0, 'duplicates' => 0, 'suppressed' => 0, 'invalid' => 0];

        $header = fgetcsv($handle);
        if ($header === false) {
            return $counts;
        }
        // Strip UTF-8 BOM from the first header cell (Excel exports).
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($h) => Str::lower(trim((string) $h)), $header);

        $seenInFile = [];

        while (($row = fgetcsv($handle)) !== false) {
            if ($row === [null] || $row === ['']) {
                continue;
            }
            $counts['total']++;

            $data = [];
            foreach ($header as $i => $key) {
                if (in_array($key, self::FIELDS, true)) {
                    $value = trim((string) ($row[$i] ?? ''));
                    $data[$key] = $value === '' ? null : $value;
                }
            }

            $email = Str::lower(trim((string) ($data['email'] ?? '')));
            if (empty($data['business_name']) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $counts['invalid']++;
                continue;
            }
            if (isset($seenInFile[$email]) || OutreachLead::where('email', $email)->exists()) {
                $counts['duplicates']++;
                continue;
            }
            if (OutreachSuppression::isSuppressed($email)) {
                $counts['suppressed']++;
                continue;
            }

            $seenInFile[$email] = true;
            $data['email'] = $email;
            $data['priority'] = in_array($data['priority'] ?? null, OutreachLead::PRIORITIES, true)
                ? $data['priority'] : 'medium';
            $data['website_status'] = in_array($data['website_status'] ?? null, OutreachLead::WEBSITE_STATUSES, true)
                ? $data['website_status'] : null;
            $data['score'] = is_numeric($data['score'] ?? null) ? (int) $data['score'] : 0;
            $data['status'] = 'new';

            OutreachLead::create($data);
            $counts['imported']++;
        }

        return $counts;
    }
}
