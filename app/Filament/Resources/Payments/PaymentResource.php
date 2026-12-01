<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Filament\Resources\Payments\Pages\CreatePayment;
use App\Filament\Resources\Payments\Pages\EditPayment;
use App\Models\Payment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'পেমেন্ট (আয়)';

    protected static ?string $modelLabel = 'পেমেন্ট';

    protected static ?string $pluralModelLabel = 'পেমেন্টসমূহ';

    protected static ?string $recordTitleAttribute = 'amount';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('পেমেন্টের তথ্য')
                    ->schema([
                        Select::make('work_id')
                            ->relationship('work', 'title')
                            ->label('কাজ (Work)')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('amount')
                            ->label('পরিমাণ (৳)')
                            ->numeric()
                            ->required(),
                        Select::make('type')
                            ->label('ধরন')
                            ->options([
                                'service_charge' => 'সার্ভিস চার্জ',
                                'product_cost' => 'পণ্যের মূল্য',
                                'refund' => 'রিফান্ড',
                            ])
                            ->default('service_charge'),
                        Select::make('method')
                            ->label('মাধ্যম')
                            ->options([
                                'bkash' => 'বিকাশ',
                                'nagad' => 'নগদ',
                                'cash' => 'ক্যাশ',
                                'bank' => 'ব্যাংক',
                            ])
                            ->default('cash'),
                        Select::make('status')
                            ->label('অবস্থা')
                            ->options([
                                'pending' => 'অপেক্ষমাণ',
                                'completed' => 'সম্পন্ন',
                                'failed' => 'ব্যর্থ',
                            ])
                            ->default('pending'),
                        TextInput::make('transaction_id')
                            ->label('ট্রানজেকশন আইডি'),
                        DateTimePicker::make('paid_at')
                            ->label('পেমেন্টের সময়'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('work.title')->label('কাজ')->limit(25)->searchable(),
                TextColumn::make('amount')->label('পরিমাণ')->money('BDT')->sortable(),
                BadgeColumn::make('type')->label('ধরন')->color(fn (string $state): string => match ($state) {
                    'service_charge' => 'success',
                    'product_cost' => 'info',
                    'refund' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('method')->label('মাধ্যম')->badge(),
                BadgeColumn::make('status')->label('অবস্থা')->color(fn (string $state): string => match ($state) {
                    'completed' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('created_at')->label('তৈরি')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('অবস্থা')->options([
                    'pending' => 'অপেক্ষমাণ',
                    'completed' => 'সম্পন্ন',
                    'failed' => 'ব্যর্থ',
                ]),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}