<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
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
                // 2026.12.09 banyak posisi per perusahaan (JSON) by msafei
                Repeater::make('positions')
                    ->label('Positions')
                    ->schema([
                        TextInput::make('role')
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('year_range')
                            ->required(),
                        TextInput::make('location'),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->minItems(1)
                    ->reorderable()
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['role'] ?? null)
                    ->columnSpanFull()
                    ->helperText('Drag untuk mengubah urutan; posisi teratas tampil lebih dulu.'),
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
