<?php

namespace App\Filament\Resources\KartuRfidResource\Pages;

use App\Filament\Resources\KartuRfidResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKartuRfids extends ListRecords
{
    protected static string $resource = KartuRfidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
