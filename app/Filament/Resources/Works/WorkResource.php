<?php

namespace App\Filament\Resources\Works;

use App\Filament\Resources\Works\Pages\ListWorks;
use App\Filament\Resources\Works\Pages\CreateWork;
use App\Filament\Resources\Works\Pages\EditWork;
use App\Models\Work;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

use App\Filament\Resources\Works\WorkResource\RelationManagers\EventsRelationManager;

class WorkResource extends Resource
{
    protected static ?string $model = Work::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'কাজসমূহ';

    protected static ?string $modelLabel = 'কাজ';

    protected static ?string $pluralModelLabel = 'কাজসমূহ';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('কাজের বিবরণ')
                    ->schema([
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->label('গ্রাহক')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('service_id')
                            ->relationship('service', 'name')
                            ->label('সেবা')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('agent_id')
                            ->relationship('agent', 'user.name')
                            ->label('এজেন্ট')
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')
                            ->label('শিরোনাম')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('বিবরণ')
                            ->required()
                            ->rows(3),
                    ])->columns(2),

                Section::make('ঠিকানা ও সময়')
                    ->schema([
                        TextInput::make('district')
                            ->label('জেলা')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('from_address')
                            ->label('শুরুর ঠিকানা'),
                        TextInput::make('to_address')
                            ->label('গন্তব্য'),
                        Toggle::make('is_inter_district')
                            ->label('আন্তঃজেলা?')
                            ->default(false),
                        Select::make('urgency')
                            ->label('জরুরিতা')
                            ->options([
                                'normal' => 'সাধারণ',
                                'express' => 'এক্সপ্রেস (দ্রুত)',
                            ])
                            ->default('normal'),
                    ])->columns(2),

                Section::make('আর্থিক তথ্য')
                    ->schema([
                        TextInput::make('service_charge')
                            ->label('সার্ভিস চার্জ (৳)')
                            ->numeric()
                            ->default(0),
                        TextInput::make('travel_charge')
                            ->label('যাতায়াত খরচ (৳)')
                            ->numeric()
                            ->default(0),
                        TextInput::make('product_cost')
                            ->label('পণ্যের মূল্য (৳)')
                            ->numeric()
                            ->default(0),
                        Select::make('payment_method')
                            ->label('পেমেন্ট মাধ্যম')
                            ->options([
                                'bkash' => 'বিকাশ',
                                'nagad' => 'নগদ',
                                'cash' => 'ক্যাশ',
                                'bank' => 'ব্যাংক',
                            ])
                            ->default('bkash'),
                        Select::make('escrow_status')
                            ->label('এসক্রো অবস্থা')
                            ->options([
                                'held' => 'আটক (Held)',
                                'released' => 'ছাড় হয়েছে (Released)',
                                'refunded' => 'ফেরত (Refunded)',
                            ])
                            ->default('held'),
                    ])->columns(2),

                Section::make('অবস্থা ও অন্যান্য')
                    ->schema([
                        Select::make('status')
                            ->label('স্ট্যাটাস')
                            ->options([
                                'new' => 'নতুন',
                                'assigned' => 'এজেন্ট নির্ধারিত',
                                'enroute' => 'পথে',
                                'working' => 'কাজ চলছে',
                                'done' => 'সম্পন্ন',
                                'cancelled' => 'বাতিল',
                            ])
                            ->required()
                            ->default('new'),
                        TextInput::make('rating')
                            ->label('রেটিং (১-৫)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(5),
                        Toggle::make('manual')
                            ->label('ম্যানুয়াল এন্ট্রি')
                            ->default(true),
                        Toggle::make('archived')
                            ->label('আর্কাইভ করা হয়েছে')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('আইডি')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('title')
                    ->label('শিরোনাম')
                    ->limit(30)
                    ->searchable(),
                TextColumn::make('customer.name')
                    ->label('গ্রাহক')
                    ->searchable(),
                TextColumn::make('service.name')
                    ->label('সেবা')
                    ->searchable(),
                TextColumn::make('agent.user.name')
                    ->label('এজেন্ট')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->label('স্ট্যাটাস')
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'info',
                        'assigned' => 'primary',
                        'enroute' => 'warning',
                        'working' => 'purple',
                        'done' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('service_charge')
                    ->label('চার্জ')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('তৈরি হয়েছে')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('স্ট্যাটাস')
                    ->options([
                        'new' => 'নতুন',
                        'assigned' => 'এজেন্ট নির্ধারিত',
                        'enroute' => 'পথে',
                        'working' => 'কাজ চলছে',
                        'done' => 'সম্পন্ন',
                        'cancelled' => 'বাতিল',
                    ]),
                SelectFilter::make('district')
                    ->label('জেলা')
                    ->options([
                        'ঢাকা' => 'ঢাকা',
                        'কুমিল্লা' => 'কুমিল্লা',
                        'কিশোরগঞ্জ' => 'কিশোরগঞ্জ',
                    ]),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

        public static function getRelations(): array
        {
            return [
                EventsRelationManager::class,
            ];
        }

    public static function getPages(): array
    {
        return [
            'index' => ListWorks::route('/'),
            'create' => CreateWork::route('/create'),
            'edit' => EditWork::route('/{record}/edit'),
        ];
    }
}