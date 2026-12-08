<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('platform')
                    ->required(),
                TextInput::make('url')
                    ->url()
                    ->required(),
                Textarea::make('svg_icon')
                    ->columnSpanFull(),
                FileUpload::make('icon_path')
                    ->label('Ikon (SVG/PNG)')
                    ->disk('public')
                    ->directory('social/icons')
                    ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/jpeg', 'image/webp'])
                    ->maxSize(2048)
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'social/icons'))
                    ->helperText('Jika kosong, pakai SVG inline di bawah.')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
