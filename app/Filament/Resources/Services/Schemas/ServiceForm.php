<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('svg_icon')
                    ->columnSpanFull(),
                FileUpload::make('icon_path')
                    ->label('Ikon (SVG/PNG)')
                    ->disk('public')
                    ->directory('services/icons')
                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                    ->maxSize(2048)
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'services/icons'))
                    ->helperText('SVG tetap SVG; PNG/JPG → WebP. Jika kosong, pakai SVG inline di bawah.')
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
