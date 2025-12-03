<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KartuRfidResource\Pages;
use App\Filament\Resources\KartuRfidResource\RelationManagers;
use App\Models\kartu_rfid;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KartuRfidResource extends Resource
{
    protected static ?string $model = kartu_rfid::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    protected static ?string $navigationLabel = 'Kartu Rfid';

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Kartu RFID';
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
            Select::make('karyawan_id')
                ->relationship('karyawan', 'nama')
                ->searchable()
                ->nullable(),
            TextInput::make('uid')
            ->required()
            ->unique(ignoreRecord: true),
            DateTimePicker::make('tanggal_register')
            ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->label('No'),
                TextColumn::make('uid')
                ->searchable(),
                TextColumn::make('karyawan.nama')
                ->label('Pemilik'),
                TextColumn::make('tanggal_register')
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
            'index' => Pages\ListKartuRfids::route('/'),
            'create' => Pages\CreateKartuRfid::route('/create'),
            'edit' => Pages\EditKartuRfid::route('/{record}/edit'),
        ];
    }
}
