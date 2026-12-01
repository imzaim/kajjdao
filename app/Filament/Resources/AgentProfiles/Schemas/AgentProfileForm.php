<?php

namespace App\Filament\Resources\AgentProfiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AgentProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('district')
                    ->required(),
                TextInput::make('nid_masked')
                    ->default(null),
                TextInput::make('vehicle')
                    ->default(null),
                Textarea::make('skills')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('rating')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('jobs_done')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('earnings')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('kyc_nid')
                    ->required(),
                Toggle::make('kyc_selfie')
                    ->required(),
                Toggle::make('kyc_references')
                    ->required(),
                Toggle::make('kyc_training')
                    ->required(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'verified' => 'Verified',
            'suspended' => 'Suspended',
            'rejected' => 'Rejected',
        ])
                    ->default('pending')
                    ->required(),
                Textarea::make('rejection_reason')
                    ->default(null)
                    ->columnSpanFull(),
                Toggle::make('is_online')
                    ->required(),
            ]);
    }
}
