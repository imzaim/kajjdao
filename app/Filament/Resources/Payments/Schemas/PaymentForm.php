<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('work_id')
                    ->relationship('work', 'title')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                Select::make('type')
                    ->options(['service_charge' => 'Service charge', 'product_cost' => 'Product cost', 'refund' => 'Refund'])
                    ->default('service_charge')
                    ->required(),
                Select::make('method')
                    ->options(['bkash' => 'Bkash', 'nagad' => 'Nagad', 'cash' => 'Cash', 'bank' => 'Bank'])
                    ->default('cash')
                    ->required(),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'completed' => 'Completed', 'failed' => 'Failed'])
                    ->default('pending')
                    ->required(),
                TextInput::make('transaction_id')
                    ->default(null),
                DateTimePicker::make('paid_at'),
            ]);
    }
}
