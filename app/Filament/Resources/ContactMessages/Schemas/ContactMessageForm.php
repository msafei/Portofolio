<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled(),
                TextInput::make('email')
                    ->label('Email address')
                    ->disabled(),
                TextInput::make('subject')
                    ->disabled(),
                TextInput::make('service')
                    ->disabled(),
                Textarea::make('message')
                    ->disabled()
                    ->rows(8)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Read',
                        'replied' => 'Replied',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->default('new'),
                TextInput::make('ip')
                    ->disabled(),
                TextInput::make('user_agent')
                    ->disabled()
                    ->columnSpanFull(),
            ]);
    }
}