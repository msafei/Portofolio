<?php

namespace App\Filament\Resources\Education\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EducationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('institution')
                    ->required(),
                TextInput::make('degree')
                    ->required(),
                TextInput::make('field_of_study'),
                TextInput::make('year_range')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                FileUpload::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('educations')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif'])
                    ->maxSize(5120)
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'educations'))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? substr($state, 8) : $state) : null)
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? $state : 'storage/'.$state) : null)
                    ->helperText('PNG/JPG/WebP → WebP; SVG tetap SVG.'),
                Toggle::make('is_present')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
