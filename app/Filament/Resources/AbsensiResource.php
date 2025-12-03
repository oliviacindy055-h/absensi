<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiResource\Pages;
use App\Filament\Resources\AbsensiResource\RelationManagers;
use App\Models\Absensi;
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

class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;

    protected static ?string $navigationLabel = 'Absensi';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Absensi';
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
                ->required(),

            TextInput::make('uid_kartu')
                ->nullable(),

            DateTimePicker::make('jam_masuk')
                ->nullable(),

            DateTimePicker::make('jam_istirahat')
                ->nullable(),

            DateTimePicker::make('jam_istirahat_masuk')
                ->nullable(),

            DateTimePicker::make('jam_keluar')
                ->nullable(),

            Select::make('perangkat_id')
                ->relationship('perangkat', 'nama')
                ->nullable(),

            Select::make('jenis')
                ->options([
                'in' => 'Masuk',
                'out' => 'Keluar',
                ])
                ->default('in'),
        ]);
}


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->label('No'),
                TextColumn::make('karyawan.nama')
                    ->label('Nama'),

                TextColumn::make('uid_kartu'),

                TextColumn::make('jam_masuk')
                    ->dateTime(),

                TextColumn::make('jam_istirahat')
                    ->dateTime(),

                TextColumn::make('jam_istirahat_masuk')
                    ->dateTime(),

                TextColumn::make('jam_keluar')
                    ->dateTime(),

                TextColumn::make('perangkat.nama')
                    ->label('Perangkat'),

                TextColumn::make('jenis')
                    ->badge(),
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
            'index' => Pages\ListAbsensis::route('/'),
            'create' => Pages\CreateAbsensi::route('/create'),
            'edit' => Pages\EditAbsensi::route('/{record}/edit'),
        ];
    }
}
