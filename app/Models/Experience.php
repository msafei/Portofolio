<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $guarded = [];

    public function getYearOnlyRangeAttribute()
    {
        $parts = array_map('trim', explode(' - ', (string) $this->year_range));
        $start = $this->normalizeYear($parts[0] ?? '');
        $end = $this->normalizeYear($parts[1] ?? '');

        return trim($start . ($end ? ' - ' . $end : ''));
    }

    private function normalizeYear(?string $value): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return '';
        }

        // Already a 4-digit year: return as-is (strtotime('2022') is parsed as 20:22 today).
        if (preg_match('/^(19|20)\d{2}$/', $value)) {
            return $value;
        }

        if (in_array(strtolower($value), ['present', 'now', 'sekarang'], true)) {
            return 'Present';
        }

        $ts = strtotime($value);

        return $ts ? date('Y', $ts) : $value;
    }
}
