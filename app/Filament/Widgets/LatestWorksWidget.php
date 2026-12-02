<?php

namespace App\Filament\Widgets;

use App\Models\Work;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Widgets\TableWidget;

class LatestWorksWidget extends TableWidget
{
    protected static ?int $sort = 6;
    protected static ?string $heading = 'সাম্প্রতিক কাজসমূহ';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Work::query()->latest()->limit(5)
            )
            ->columns([
                TextColumn::make('id')->label('আইডি'),
                TextColumn::make('title')->label('শিরোনাম')->limit(40)->searchable(),
                TextColumn::make('customer.name')->label('গ্রাহক'),
                TextColumn::make('service.name')->label('সেবা'),
                TextColumn::make('district')->label('জেলা')->badge(),
                BadgeColumn::make('status')->label('স্ট্যাটাস')->colors([
                    'primary' => 'new',
                    'info'    => 'assigned',
                    'warning' => 'enroute',
                    'purple'  => 'working',
                    'success' => 'done',
                    'danger'  => 'cancelled',
                ]),
                TextColumn::make('service_charge')->label('চার্জ')->money('BDT'),
TextColumn::make('created_at')->label('তৈরি')->dateTime('d M Y, h:i A'),
                ])
            ->paginated(false)
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}