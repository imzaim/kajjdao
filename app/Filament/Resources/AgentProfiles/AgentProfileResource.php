<?php

namespace App\Filament\Resources\AgentProfiles;

use App\Models\AgentProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\AgentProfiles\Pages\ListAgentProfiles;
use App\Filament\Resources\AgentProfiles\Pages\CreateAgentProfile;
use App\Filament\Resources\AgentProfiles\Pages\EditAgentProfile;

class AgentProfileResource extends Resource
{
    protected static ?string $model = AgentProfile::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'এজেন্ট প্রোফাইল';

    protected static ?string $modelLabel = 'এজেন্ট প্রোফাইল';

    protected static ?string $pluralModelLabel = 'এজেন্ট প্রোফাইল';

    protected static ?string $recordTitleAttribute = 'user_id';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('পরিচয়')
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('district')
                            ->required()
                            ->maxLength(50),
                        TextInput::make('nid_masked')
                            ->label('NID (মাস্কড)')
                            ->maxLength(20),
                        TextInput::make('vehicle')
                            ->label('বাহন/সরঞ্জাম')
                            ->maxLength(100),
                    ])->columns(2),

                Section::make('দক্ষতা ও পরিসংখ্যান')
                    ->schema([
                        TagsInput::make('skills')
                            ->label('দক্ষতা')
                            ->placeholder('নতুন দক্ষতা যোগ করুন'),
                        TextInput::make('rating')
                            ->label('রেটিং (০–৫)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(5)
                            ->step(0.01)
                            ->default(0),
                        TextInput::make('jobs_done')
                            ->label('সম্পন্ন কাজ')
                            ->numeric()
                            ->default(0),
                        TextInput::make('earnings')
                            ->label('মোট আয় (৳)')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),

                Section::make('🛡️ KYC চেকলিস্ট')
                    ->description('চারটি চেক সম্পূর্ণ না হলে এজেন্টকে verified করা যাবে না')
                    ->schema([
                        Toggle::make('kyc_nid')->label('NID যাচাই সম্পন্ন'),
                        Toggle::make('kyc_selfie')->label('সেলফি মিলেছে'),
                        Toggle::make('kyc_references')->label('রেফারেন্স যাচাই'),
                        Toggle::make('kyc_training')->label('প্রশিক্ষণ সম্পন্ন'),
                    ])->columns(2),

                Section::make('অবস্থা')
                    ->schema([
                        Select::make('status')
                            ->label('অবস্থা')
                            ->options([
                                'pending' => 'অপেক্ষমাণ',
                                'verified' => 'যাচাইকৃত',
                                'suspended' => 'সাসপেন্ড',
                                'rejected' => 'প্রত্যাখ্যাত',
                            ])
                            ->required()
                            ->default('pending'),
                        Textarea::make('rejection_reason')
                            ->label('প্রত্যাখ্যানের কারণ')
                            ->rows(2),
                        Toggle::make('is_online')
                            ->label('অনলাইন')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('এজেন্ট')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('district')
                    ->label('জেলা')
                    ->badge()
                    ->color('info'),
                TextColumn::make('vehicle')
                    ->label('বাহন/সরঞ্জাম')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rating')
                    ->label('রেটিং')
                    ->suffix(' ★')
                    ->sortable(),
                TextColumn::make('jobs_done')
                    ->label('কাজ')
                    ->sortable(),
                TextColumn::make('earnings')
                    ->label('আয়')
                    ->money('BDT')
                    ->sortable(),
                IconColumn::make('kyc_nid')->label('NID')->boolean(),
                IconColumn::make('kyc_selfie')->label('সেলফি')->boolean(),
                IconColumn::make('kyc_references')->label('রেফারেন্স')->boolean(),
                IconColumn::make('kyc_training')->label('প্রশিক্ষণ')->boolean(),
                TextColumn::make('status')
                    ->label('অবস্থা')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'pending' => 'warning',
                        'suspended' => 'danger',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                IconColumn::make('is_online')
                    ->label('অনলাইন')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('অবস্থা')
                    ->options([
                        'verified' => 'যাচাইকৃত',
                        'pending' => 'অপেক্ষমাণ',
                        'suspended' => 'সাসপেন্ড',
                        'rejected' => 'প্রত্যাখ্যাত',
                    ]),
                SelectFilter::make('district')
                    ->label('জেলা')
                    ->options([
                        'ঢাকা' => 'ঢাকা',
                        'কুমিল্লা' => 'কুমিল্লা',
                        'কিশোরগঞ্জ' => 'কিশোরগঞ্জ',
                        'সিলেট' => 'সিলেট',
                        'চট্টগ্রাম' => 'চট্টগ্রাম',
                        'রাজশাহী' => 'রাজশাহী',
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAgentProfiles::route('/'),
            'create' => CreateAgentProfile::route('/create'),
            'edit' => EditAgentProfile::route('/{record}/edit'),
        ];
    }
}