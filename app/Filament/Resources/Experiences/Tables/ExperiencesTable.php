<?php

namespace App\Filament\Resources\Experiences\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class ExperiencesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company')
                    ->searchable(),
                // 2026.12.09 tampilkan jumlah & jabatan utama by msafei
                TextColumn::make('position_count')
                    ->label('Positions')
                    ->getStateUsing(fn ($record) => $record->position_count)
                    ->badge(),
                TextColumn::make('primary_role')
                    ->label('Primary role')
                    ->getStateUsing(fn ($record) => $record->primary_role)
                    ->limit(45),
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
                TextColumn::make('theme_color')
                    ->searchable(),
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
