<?php

namespace App\Filament\Resources\PerangkatIotResource\Pages;

use App\Filament\Resources\PerangkatIotResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPerangkatIots extends ListRecords
{
    protected static string $resource = PerangkatIotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
