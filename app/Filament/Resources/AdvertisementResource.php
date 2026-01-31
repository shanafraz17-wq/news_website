<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdvertisementResource\Pages;
use App\Filament\Resources\AdvertisementResource\RelationManagers;
use App\Models\Advertisement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdvertisementResource extends Resource
{
    protected static ?string $model = Advertisement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationGroup = 'Marketing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Ad Configuration')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('position')
                            ->options([
                                'header' => 'Header',
                                'sidebar' => 'Sidebar',
                                'in-article' => 'In-Article',
                                'footer' => 'Footer',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('type')
                            ->options([
                                'image' => 'Image Banner',
                                'code' => 'Custom Script/Code',
                            ])
                            ->required()
                            ->live()
                            ->native(false),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Ad Content')
                    ->schema([
                        Forms\Components\FileUpload::make('ad_image')
                            ->image()
                            ->directory('ads')
                            ->visible(fn (Forms\Get $get) => $get('type') === 'image'),
                        Forms\Components\TextInput::make('ad_link')
                            ->label('Destination URL')
                            ->url()
                            ->maxLength(255)
                            ->visible(fn (Forms\Get $get) => $get('type') === 'image'),
                        Forms\Components\Textarea::make('ad_code')
                            ->label('HTML/Script Code')
                            ->rows(5)
                            ->columnSpanFull()
                            ->visible(fn (Forms\Get $get) => $get('type') === 'code'),
                    ]),

                Forms\Components\Section::make('Duration')
                    ->schema([
                        Forms\Components\DateTimePicker::make('starts_at')
                            ->label('Start Date')
                            ->native(false),
                        Forms\Components\DateTimePicker::make('ends_at')
                            ->label('End Date')
                            ->native(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),
                Tables\Columns\TextColumn::make('starts_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('ends_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdvertisements::route('/'),
            'create' => Pages\CreateAdvertisement::route('/create'),
            'edit' => Pages\EditAdvertisement::route('/{record}/edit'),
        ];
    }
}
