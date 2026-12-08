<?php

namespace App\Console\Commands;

use App\Models\Certificate;
use Illuminate\Console\Command;

class ImportCertificates extends Command
{
    protected $signature = 'certificates:import {path} {--dry-run}';

    protected $description = 'Import certificates/licenses from a CSV (LinkedIn export or template). Upserts by name + issuing organization.';

    public function handle(): int
    {
        $path = $this->argument('path');

        if (! is_file($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($path));
        $lines = preg_split('/\r\n|\n|\r/', trim((string) $raw));

        if (count($lines) < 2) {
            $this->error('CSV is empty or has no data rows.');

            return self::FAILURE;
        }

        $header = array_map(fn ($h) => strtolower(trim($h)), str_getcsv(array_shift($lines)));

        $col = function (array $names) use ($header): ?int {
            foreach ($names as $n) {
                $i = array_search(strtolower($n), $header, true);
                if ($i !== false) {
                    return $i;
                }
            }

            return null;
        };

        $cName = $col(['name']);
        $cOrg = $col(['authority', 'issuing organization', 'organization', 'issuer']);
        $cIssue = $col(['started on', 'issue date', 'issued', 'issue', 'date']);
        $cExpire = $col(['finished on', 'expiration date', 'expires', 'expiry']);
        $cId = $col(['license number', 'credential id', 'credential_id']);
        $cUrl = $col(['url', 'credential url', 'credential_url']);

        if ($cName === null) {
            $this->error('CSV must contain a "Name" column.');

            return self::FAILURE;
        }

        $order = (int) Certificate::max('sort_order');
        $created = 0;
        $updated = 0;
        $skipped = 0;
        $dry = (bool) $this->option('dry-run');

        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }

            $row = str_getcsv($line);

            $get = fn (?int $i) => ($i !== null && isset($row[$i])) ? trim((string) $row[$i]) : null;

            $name = $get($cName);
            $org = $get($cOrg) ?: 'LinkedIn';

            if (! $name) {
                $skipped++;

                continue;
            }

            $data = [
                'issuing_organization' => $org,
                'issue_date' => $get($cIssue) ?: '',
                'expiration_date' => $get($cExpire) ?: null,
                'credential_id' => $get($cId) ?: null,
                'credential_url' => $get($cUrl) ?: null,
            ];

            if ($dry) {
                $this->line("[dry] {$name} — {$org}");
                $created++;

                continue;
            }

            $existing = Certificate::where('name', $name)
                ->where('issuing_organization', $org)
                ->first();

            if ($existing) {
                $existing->update($data);
                $updated++;
            } else {
                $order++;
                Certificate::create(array_merge($data, ['name' => $name, 'sort_order' => $order]));
                $created++;
            }
        }

        $this->info(($dry ? 'DRY-RUN ' : '')."done: created={$created} updated={$updated} skipped={$skipped}");

        return self::SUCCESS;
    }
}