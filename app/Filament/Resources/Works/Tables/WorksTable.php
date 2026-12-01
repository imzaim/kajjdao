<?php

namespace App\Filament\Resources\Works\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('customer.name')
                    ->searchable(),
                TextColumn::make('service.name')
                    ->searchable(),
                TextColumn::make('agent.id')
                    ->searchable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('district')
                    ->searchable(),
                TextColumn::make('from_address')
                    ->searchable(),
                TextColumn::make('to_address')
                    ->searchable(),
                IconColumn::make('is_inter_district')
                    ->boolean(),
                TextColumn::make('urgency')
                    ->badge(),
                TextColumn::make('service_charge')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('travel_charge')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('product_cost')
                    ->money()
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->badge(),
                TextColumn::make('escrow_status')
                    ->badge(),
                TextColumn::make('status')
                    ->badge(),
                TextColumn::make('stage_at')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('manual')
                    ->boolean(),
                TextColumn::make('rating')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('archived')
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
