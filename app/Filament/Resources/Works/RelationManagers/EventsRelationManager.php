<?php

namespace App\Filament\Resources\Works\WorkResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    protected static ?string $recordTitleAttribute = 'description';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                BadgeColumn::make('event_type')
                    ->label('ধাপ')
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'info',
                        'assigned' => 'primary',
                        'enroute' => 'warning',
                        'working' => 'purple',
                        'done' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'তৈরি',
                        'assigned' => 'বরাদ্দ',
                        'enroute' => 'যাত্রায়',
                        'working' => 'কাজ চলছে',
                        'done' => 'সম্পন্ন',
                        default => $state,
                    }),
                TextColumn::make('description')
                    ->label('বিবরণ')
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('সময়')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->headerActions([]) // নতুন ইভেন্ট ম্যানুয়াল যোগ করার বাটন আপাতত বন্ধ রাখা হলো
            ->actions([]) // এডিট/ডিলিট বাটন বন্ধ
            ->bulkActions([]);
    }
}