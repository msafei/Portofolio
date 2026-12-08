<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('issuing_organization')
                    ->required(),
                TextInput::make('issue_date')
                    ->required(),
                TextInput::make('expiration_date'),
                TextInput::make('credential_id'),
                TextInput::make('credential_url')
                    ->url(),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('certificates')
                    ->visibility('public')
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'certificates')),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
