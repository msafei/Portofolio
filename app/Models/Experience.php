<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $guarded = [];

    // 2026.12.09 simpan banyak jabatan per perusahaan by msafei
    protected $casts = [
        'positions' => 'array',
    ];

    public function getPositionListAttribute(): array
    {
        $positions = is_array($this->positions) ? $this->positions : [];

        $positions = array_values(array_filter($positions, function ($position) {
            return is_array($position) && trim((string) ($position['role'] ?? '')) !== '';
        }));

        // 2026.12.09 fallback data lama yang belum punya positions by msafei
        if ($positions === [] && ($this->role || $this->year_range)) {
            $positions[] = [
                'role' => $this->role,
                'year_range' => $this->year_range,
                'location' => null,
            ];
        }

        return $positions;
    }

    public function getPositionCountAttribute(): int
    {
        return count($this->position_list);
    }

    public function getPrimaryRoleAttribute(): ?string
    {
        return $this->position_list[0]['role'] ?? $this->role;
    }

    public function getYearOnlyRangeAttribute()
    {
        $starts = [];
        $ends = [];

        foreach ($this->position_list as $position) {
            $parts = array_map('trim', explode(' - ', (string) ($position['year_range'] ?? '')));
            $start = $this->normalizeYear($parts[0] ?? '');
            $end = $this->normalizeYear($parts[1] ?? '');

            if ($start !== '') {
                $starts[] = $start;
            }

            if ($end !== '') {
                $ends[] = $end;
            }
        }

        if ($starts === [] && $ends === []) {
            return '';
        }

        $start = $starts !== [] ? min($starts) : '';
        $hasPresent = $this->is_present || in_array('Present', $ends, true);
        $end = $hasPresent ? 'Present' : ($ends !== [] ? max($ends) : '');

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
