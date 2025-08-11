<?php

namespace App\Filament\P2\Resources\SpeakerResource\Pages;

use App\Filament\P2\Resources\SpeakerResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSpeaker extends EditRecord
{
    protected static string $resource = SpeakerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
