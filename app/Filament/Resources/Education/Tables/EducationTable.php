<?php

namespace App\Filament\Resources\Education\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class EducationTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('institution')
                    ->searchable(),
                TextColumn::make('degree')
                    ->searchable(),
                TextColumn::make('field_of_study')
                    ->searchable(),
                TextColumn::make('year_range')
                    ->searchable(),
                ImageColumn::make('logo_path')
                    ->disk('public')
                    ->getStateUsing(fn ($record) => $record->logo_path ? (str_starts_with($record->logo_path, 'storage/') ? substr($record->logo_path, 8) : $record->logo_path) : null)
                    ->height(32),
                IconColumn::make('is_present')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
