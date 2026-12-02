<?php

namespace App\Filament\Resources\Disputes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DisputeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('work_id')
                    ->relationship('work', 'title')
                    ->required(),
                Select::make('reported_by')
                    ->options(['customer' => 'Customer', 'agent' => 'Agent', 'admin' => 'Admin'])
                    ->default('customer')
                    ->required(),
                Select::make('category')
                    ->options([
            'delay' => 'Delay',
            'quality' => 'Quality',
            'behavior' => 'Behavior',
            'payment' => 'Payment',
            'damage' => 'Damage',
        ])
                    ->default('delay')
                    ->required(),
                Select::make('priority')
                    ->options(['high' => 'High', 'medium' => 'Medium', 'low' => 'Low'])
                    ->default('medium')
                    ->required(),
                Select::make('status')
                    ->options([
            'open' => 'Open',
            'investigating' => 'Investigating',
            'resolved' => 'Resolved',
            'rejected' => 'Rejected',
        ])
                    ->default('open')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('agent_response')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('resolution_note')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('resolution_type')
                    ->options(['refund' => 'Refund', 'release' => 'Release', 'warning' => 'Warning', 'reject' => 'Reject'])
                    ->default(null),
                TextInput::make('refund_amount')
                    ->numeric()
                    ->default(null),
                DateTimePicker::make('sla_deadline'),
                DateTimePicker::make('resolved_at'),
            ]);
    }
}
