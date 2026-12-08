<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('tags')
                    ->required(),
                FileUpload::make('image_path')
                    ->image()
                    ->disk('public')
                    ->directory('projects')
                    ->visibility('public')
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'projects')),
                FileUpload::make('gallery')
                    ->label('Galeri')
                    ->multiple()
                    ->image()
                    ->disk('public')
                    ->directory('projects/gallery')
                    ->visibility('public')
                    ->saveUploadedFileUsing(fn ($file) => \App\Support\WebpUpload::store($file, 'projects/gallery'))
                    ->columnSpanFull(),
                Textarea::make('short_description')
                    ->columnSpanFull(),
                Textarea::make('full_description')
                    ->columnSpanFull(),
                TextInput::make('role_detail'),
                TextInput::make('tech_stack'),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('url')
                    ->url(),
                TextInput::make('github_url')
                    ->url(),
            ]);
    }
}
