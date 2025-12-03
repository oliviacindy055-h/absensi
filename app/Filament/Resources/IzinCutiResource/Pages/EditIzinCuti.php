<?php

namespace App\Filament\Resources\IzinCutiResource\Pages;

use App\Filament\Resources\IzinCutiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIzinCuti extends EditRecord
{
    protected static string $resource = IzinCutiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
