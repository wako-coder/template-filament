<?php

namespace App\Filament\Resources\LessonMaterialResource\Pages;

use App\Filament\Resources\LessonMaterialResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLessonMaterial extends EditRecord
{
    protected static string $resource = LessonMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
