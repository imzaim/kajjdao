<?php

namespace App\Filament\Resources\AgentProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AgentProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('district')
                    ->searchable(),
                TextColumn::make('nid_masked')
                    ->searchable(),
                TextColumn::make('vehicle')
                    ->searchable(),
                TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('jobs_done')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('earnings')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('kyc_nid')
                    ->boolean(),
                IconColumn::make('kyc_selfie')
                    ->boolean(),
                IconColumn::make('kyc_references')
                    ->boolean(),
                IconColumn::make('kyc_training')
                    ->boolean(),
                TextColumn::make('status')
                    ->badge(),
                IconColumn::make('is_online')
                    ->boolean(),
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
