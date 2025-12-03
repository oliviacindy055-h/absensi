<?php

namespace App\Filament\Resources\KartuRfidResource\Pages;

use App\Filament\Resources\KartuRfidResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKartuRfid extends EditRecord
{
    protected static string $resource = KartuRfidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
