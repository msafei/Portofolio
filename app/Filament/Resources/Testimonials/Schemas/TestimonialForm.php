<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('role')
                    ->required(),
                Textarea::make('quote')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('avatar_path')
                    ->label('Avatar')
                    ->disk('public')
                    ->directory('testimonials')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif'])
                    ->maxSize(5120)
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'testimonials'))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? substr($state, 8) : $state) : null)
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? $state : 'storage/'.$state) : null)
                    ->helperText('PNG/JPG/WebP → WebP; SVG tetap SVG.'),
                TextInput::make('rating')
                    ->required()
                    ->numeric()
                    ->default(5),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
