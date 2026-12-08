<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->required(),
                TextInput::make('year_range')
                    ->required(),
                TextInput::make('role')
                    ->required(),
                FileUpload::make('logo_path')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('experiences')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif'])
                    ->maxSize(5120)
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'experiences'))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? substr($state, 8) : $state) : null)
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? $state : 'storage/'.$state) : null)
                    ->helperText('PNG/JPG/WebP → WebP; SVG tetap SVG.'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Toggle::make('is_present')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('theme_color')
                    ->required()
                    ->default('#ffa812'),
            ]);
    }
}
