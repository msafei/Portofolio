<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile;

class Account extends EditProfile
{
    protected static ?string $slug = 'account';

    public static function getLabel(): string
    {
        return 'Account';
    }

    public function getTitle(): string
    {
        return 'Account';
    }

    public function getHeading(): string
    {
        return 'Account';
    }
}