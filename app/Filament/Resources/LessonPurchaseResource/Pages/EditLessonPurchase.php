<?php

namespace App\Filament\Resources\LessonPurchaseResource\Pages;

use App\Filament\Resources\LessonPurchaseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLessonPurchase extends EditRecord
{
    protected static string $resource = LessonPurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
