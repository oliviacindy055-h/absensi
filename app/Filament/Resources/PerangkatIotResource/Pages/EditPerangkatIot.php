<?php

namespace App\Filament\Resources\PerangkatIotResource\Pages;

use App\Filament\Resources\PerangkatIotResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPerangkatIot extends EditRecord
{
    protected static string $resource = PerangkatIotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
