<?php

// 2026.12.09 tambah kolom positions untuk banyak jabatan per perusahaan by msafei

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->jsonb('positions')->nullable();
        });

        DB::table('experiences')->orderBy('id')->get()->each(function ($experience) {
            $positions = [];

            if ($experience->role || $experience->year_range) {
                $positions[] = [
                    'role' => (string) $experience->role,
                    'year_range' => (string) $experience->year_range,
                    'location' => null,
                ];
            }

            DB::table('experiences')->where('id', $experience->id)->update([
                'positions' => json_encode($positions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        });

        // 2026.12.09 role/year_range lama boleh kosong; sumber utama = positions by msafei
        DB::statement('ALTER TABLE experiences ALTER COLUMN role DROP NOT NULL');
        DB::statement('ALTER TABLE experiences ALTER COLUMN year_range DROP NOT NULL');
    }

    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn('positions');
        });
    }
};