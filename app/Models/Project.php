<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (blank($project->public_id)) {
                $project->public_id = self::generatePublicId();
            }
        });
    }

    public static function generatePublicId(): string
    {
        do {
            $code = strtolower(Str::random(8));
        } while (self::query()->where('public_id', $code)->exists());

        return $code;
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
        ];
    }
}
