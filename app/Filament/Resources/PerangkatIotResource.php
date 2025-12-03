<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PerangkatIotResource\Pages;
use App\Filament\Resources\PerangkatIotResource\RelationManagers;
use App\Models\prangkat_iot;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PerangkatIotResource extends Resource
{
    protected static ?string $model = Prangkat_iot::class;

    protected static ?string $navigationLabel = 'Perangkat IoT';

    protected static ?string $navigationIcon = 'heroicon-o-cog-8-tooth';

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Perangkat IoT';
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    protected static ?string $navigationGroup = 'Manage Absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                ->required(),
                TextInput::make('lokasi')
                ->nullable(),
                TextInput::make('device_id')
                ->required()
                ->unique(ignoreRecord: true),
                TextInput::make('api_key')
                ->disabled()
                ->dehydrated(),
                Toggle::make('is_active')
                ->default(true)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->label('No'),
                TextColumn::make('nama')
                ->searchable(),
                TextColumn::make('device_id')
                ->copyable(),
                TextColumn::make('api_key')
                ->copyable()
                ->label('API Key'),
                TextColumn::make('lokasi'),
                TextColumn::make('last_online')
                ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPerangkatIots::route('/'),
            'create' => Pages\CreatePerangkatIot::route('/create'),
            'edit' => Pages\EditPerangkatIot::route('/{record}/edit'),
        ];
    }
}
