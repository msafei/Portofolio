<?php

namespace App\Filament\Resources\Profiles\Schemas;

use App\Support\WebpUpload;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Contoh: SOFTWARE ENGINEER'),
                TextInput::make('portfolio_subtitle')
                    ->label('Portfolio Subtitle')
                    ->default('Vol. 1 — The Portofolio'),
                TextInput::make('subtitle')
                    ->label('Subtitle'),
                TextInput::make('start_year')
                    ->required()
                    ->numeric()
                    ->default(2020),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->maxLength(255),
                Textarea::make('bio')
                    ->required()
                    ->rows(6)
                    ->columnSpanFull(),
                FileUpload::make('media_path')
                    ->label('Foto profil')
                    ->disk('public')
                    ->directory('profile')
                    ->image()
                    ->maxSize(20480)
                    ->saveUploadedFileUsing(fn ($file) => WebpUpload::store($file, 'profile', 82, 1200))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? substr($state, 8) : $state) : null)
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? $state : 'storage/'.$state) : null)
                    ->helperText('JPG/PNG/WebP → otomatis WebP (maks 1200px).')
                    ->columnSpanFull(),
                FileUpload::make('resume_link')
                    ->label('CV (PDF)')
                    ->disk('public')
                    ->directory('resumes')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240)
                    ->saveUploadedFileUsing(fn ($file) => $file->store('resumes', 'public'))
                    ->formatStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? substr($state, 8) : $state) : null)
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? (str_starts_with($state, 'storage/') ? $state : 'storage/'.$state) : null)
                    ->helperText('PDF maks 10MB.')
                    ->columnSpanFull(),
                Hidden::make('media_type')->default('image'),
                TextInput::make('media_title'),
                TextInput::make('media_subtitle'),
            ]);
    }
}