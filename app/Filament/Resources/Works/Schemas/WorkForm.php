<?php

namespace App\Filament\Resources\Works\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WorkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->required(),
                Select::make('service_id')
                    ->relationship('service', 'name')
                    ->required(),
                Select::make('agent_id')
                    ->relationship('agent', 'id')
                    ->default(null),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('district')
                    ->required(),
                TextInput::make('from_address')
                    ->default(null),
                TextInput::make('to_address')
                    ->default(null),
                Toggle::make('is_inter_district')
                    ->required(),
                Select::make('urgency')
                    ->options(['normal' => 'Normal', 'express' => 'Express'])
                    ->default('normal')
                    ->required(),
                TextInput::make('service_charge')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('travel_charge')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('product_cost')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->prefix('$'),
                Select::make('payment_method')
                    ->options(['bkash' => 'Bkash', 'nagad' => 'Nagad', 'cash' => 'Cash', 'bank' => 'Bank'])
                    ->default('bkash')
                    ->required(),
                Select::make('escrow_status')
                    ->options(['held' => 'Held', 'released' => 'Released', 'refunded' => 'Refunded'])
                    ->default('held')
                    ->required(),
                Select::make('status')
                    ->options([
            'new' => 'New',
            'assigned' => 'Assigned',
            'enroute' => 'Enroute',
            'working' => 'Working',
            'done' => 'Done',
            'cancelled' => 'Cancelled',
        ])
                    ->default('new')
                    ->required(),
                DateTimePicker::make('stage_at'),
                Toggle::make('manual')
                    ->required(),
                TextInput::make('rating')
                    ->numeric()
                    ->default(null),
                Toggle::make('archived')
                    ->required(),
            ]);
    }
}
