<?php

namespace App\Filament\Resources\Disputes;

use App\Filament\Resources\Disputes\Pages\ListDisputes;
use App\Filament\Resources\Disputes\Pages\CreateDispute;
use App\Filament\Resources\Disputes\Pages\EditDispute;
use App\Models\Dispute;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class DisputeResource extends Resource
{
    protected static ?string $model = Dispute::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?string $navigationLabel = 'অভিযোগ ও বিরোধ';

    protected static ?string $modelLabel = 'অভিযোগ';

    protected static ?string $pluralModelLabel = 'অভিযোগসমূহ';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'description';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('অভিযোগের তথ্য')
                ->schema([
                    Select::make('work_id')
                        ->relationship('work', 'title')
                        ->label('সম্পর্কিত কাজ')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('reported_by')
                        ->label('কে জানিয়েছে')
                        ->options([
                            'customer' => 'গ্রাহক',
                            'agent'    => 'এজেন্ট',
                            'admin'    => 'অ্যাডমিন',
                        ])
                        ->default('customer')
                        ->required(),
                    Select::make('category')
                        ->label('ধরন')
                        ->options([
                            'delay'    => 'দেরি',
                            'quality'  => 'পণ্যের মান',
                            'behavior' => 'আচরণ',
                            'payment'  => 'পেমেন্ট',
                            'damage'   => 'ক্ষতি',
                        ])
                        ->required(),
                    Select::make('priority')
                        ->label('অগ্রাধিকার')
                        ->options([
                            'high'   => 'উচ্চ',
                            'medium' => 'মাঝারি',
                            'low'    => 'নিম্ন',
                        ])
                        ->default('medium')
                        ->required(),
                    Select::make('status')
                        ->label('অবস্থা')
                        ->options([
                            'open'          => 'খোলা',
                            'investigating' => 'তদারকিতে',
                            'resolved'      => 'নিষ্পত্তি',
                            'rejected'      => 'প্রত্যাখ্যাত',
                        ])
                        ->default('open')
                        ->required(),
                    DateTimePicker::make('sla_deadline')
                        ->label('SLA শেষ সময়')
                        ->helperText('প্রপোজাল: ২৪ ঘণ্টায় সাড়া, ৭ দিনে সমাধান'),
                ])->columns(2),

            Section::make('বক্তব্য')
                ->schema([
                    Textarea::make('description')
                        ->label('গ্রাহকের বক্তব্য')
                        ->required()
                        ->rows(3),
                    Textarea::make('agent_response')
                        ->label('এজেন্টের বক্তব্য')
                        ->rows(3),
                ]),

            Section::make('নিষ্পত্তি')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Select::make('resolution_type')
                        ->label('সিদ্ধান্তের ধরন')
                        ->options([
                            'refund'  => 'গ্রাহককে রিফান্ড',
                            'release' => 'এজেন্টকে ছাড়',
                            'warning' => 'এজেন্টকে সতর্কতা',
                            'reject'  => 'অভিযোগ খারিজ',
                        ]),
                    TextInput::make('refund_amount')
                        ->label('রিফান্ডের পরিমাণ (৳)')
                        ->numeric(),
                    Textarea::make('resolution_note')
                        ->label('সিদ্ধান্তের কারণ')
                        ->rows(3),
                    DateTimePicker::make('resolved_at')
                        ->label('নিষ্পত্তির সময়'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('আইডি')->sortable(),
                TextColumn::make('work.title')->label('কাজ')->limit(25)->searchable(),
                BadgeColumn::make('reported_by')->label('কে')->color(fn ($s): string => match ($s) {
                    'customer' => 'info',
                    'agent'    => 'success',
                    default    => 'gray',
                }),
                BadgeColumn::make('category')->label('ধরন')->color(fn ($s): string => match ($s) {
                    'delay'    => 'warning',
                    'quality'  => 'info',
                    'behavior' => 'danger',
                    'payment'  => 'primary',
                    'damage'   => 'danger',
                    default    => 'gray',
                }),
                BadgeColumn::make('priority')->label('অগ্রাধিকার')->color(fn ($s): string => match ($s) {
                    'high'   => 'danger',
                    'medium' => 'warning',
                    default  => 'gray',
                }),
                BadgeColumn::make('status')->label('অবস্থা')->color(fn ($s): string => match ($s) {
                    'open'          => 'warning',
                    'investigating' => 'info',
                    'resolved'      => 'success',
                    'rejected'      => 'danger',
                    default         => 'gray',
                }),
                TextColumn::make('sla_deadline')
                    ->label('SLA')
                    ->dateTime('d M Y, h:i A')
                    ->color(fn (Dispute $r): string => $r->isOverdue() ? 'danger' : 'gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    'open' => 'খোলা', 'investigating' => 'তদারকিতে',
                    'resolved' => 'নিষ্পত্তি', 'rejected' => 'প্রত্যাখ্যাত',
                ]),
                SelectFilter::make('priority')->options([
                    'high' => 'উচ্চ', 'medium' => 'মাঝারি', 'low' => 'নিম্ন',
                ]),
            ])
            ->actions([EditAction::make(), DeleteAction::make()])
            ->bulkActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index'  => ListDisputes::route('/'),
            'create' => CreateDispute::route('/create'),
            'edit'   => EditDispute::route('/{record}/edit'),
        ];
    }
}