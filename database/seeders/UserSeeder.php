<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'msafei'],
            [
                'name' => 'MUHAMAD SAFEI',
                'email' => 'msafei@msvei.my.id',
                'password' => Hash::make('Msvei.180396'),
            ]
        );
    }
}
