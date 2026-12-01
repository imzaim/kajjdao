<?php

namespace App\Filament\Resources\Payouts;

use App\Filament\Resources\Payouts\Pages\ListPayouts;
use App\Filament\Resources\Payouts\Pages\CreatePayout;
use App\Filament\Resources\Payouts\Pages\EditPayout;
use App\Models\Payout;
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

class PayoutResource extends Resource
{
    protected static ?string $model = Payout::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'পেআউট (ব্যয়)';

    protected static ?string $modelLabel = 'পেআউট';

    protected static ?string $pluralModelLabel = 'পেআউটসমূহ';

    protected static ?string $recordTitleAttribute = 'amount';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('পেআউটের তথ্য')
                    ->schema([
                        Select::make('agent_id')
                            ->label('এজেন্ট')
                            ->options(function () {
                                return \App\Models\AgentProfile::with('user')
                                    ->get()
                                    ->pluck('user.name', 'id')
                                    ->filter();
                            })
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('amount')
                            ->label('পরিমাণ (৳)')
                            ->numeric()
                            ->required(),
                        Select::make('method')
                            ->label('মাধ্যম')
                            ->options([
                                'bkash' => 'বিকাশ',
                                'nagad' => 'নগদ',
                                'bank' => 'ব্যাংক',
                            ])
                            ->default('bkash'),
                        Select::make('status')
                            ->label('অবস্থা')
                            ->options([
                                'pending' => 'অপেক্ষমাণ',
                                'approved' => 'অনুমোদিত',
                                'paid' => 'পরিশোধিত',
                                'rejected' => 'প্রত্যাখ্যাত',
                            ])
                            ->default('pending'),
                        TextInput::make('transaction_id')
                            ->label('ট্রানজেকশন আইডি'),
                        DateTimePicker::make('paid_at')
                            ->label('পরিশোধের সময়'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('agent.user.name')->label('এজেন্ট')->searchable(),
                TextColumn::make('amount')->label('পরিমাণ')->money('BDT')->sortable(),
                TextColumn::make('method')->label('মাধ্যম')->badge(),
                BadgeColumn::make('status')->label('অবস্থা')->color(fn (string $state): string => match ($state) {
                    'paid' => 'success',
                    'approved' => 'info',
                    'pending' => 'warning',
                    'rejected' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('created_at')->label('তৈরি')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('অবস্থা')->options([
                    'pending' => 'অপেক্ষমাণ',
                    'approved' => 'অনুমোদিত',
                    'paid' => 'পরিশোধিত',
                    'rejected' => 'প্রত্যাখ্যাত',
                ]),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index' => ListPayouts::route('/'),
            'create' => CreatePayout::route('/create'),
            'edit' => EditPayout::route('/{record}/edit'),
        ];
    }
}