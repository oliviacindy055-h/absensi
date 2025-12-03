<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KaryawanResource\Pages;
use App\Filament\Resources\KaryawanResource\RelationManagers;
use App\Models\Karyawan;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KaryawanResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static ?string $navigationIcon = 'heroicon-c-user-group';

    protected static ?string $navigationLabel = 'Karyawan';
    
    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Karyawan';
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
                ->required()
                ->label('Nama Lengkap'),
                TextInput::make('no_hp')
                ->required()
                ->label('No. Handphone'),
                TextInput::make('alamat')
                ->required()
                ->label('Alamat'),
                TextInput::make('email')
                ->email()
                ->nullable()
                ->label('Email')
                ->required(),
                TextInput::make('jabatan')
                ->nullable()
                ->label('Jabatan')
                ->required(),
                Select::make('status')
                ->required()
                ->label('Status Karyawan')
                ->options([
                    'aktif' => 'Aktif',
                    'nonaktif' => 'Nonaktif'
                    ])
                ->default('aktif'),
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
                TextCOlumn::make('no_hp'),
                TextColumn::make('alamat'),
                TextColumn::make('email'),
                TextColumn::make('jabatan'),
                TextColumn::make('status')
                ->badge(),
            ])
            ->filters([
                SelectFilter::make('status')
                ->options([
                    'aktif' => 'Aktif',
                    'nonaktif' => 'Nonaktif',
                ]),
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
            'index' => Pages\ListKaryawans::route('/'),
            'create' => Pages\CreateKaryawan::route('/create'),
            'edit' => Pages\EditKaryawan::route('/{record}/edit'),
        ];
    }
}
