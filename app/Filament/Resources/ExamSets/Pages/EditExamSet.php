<?php

namespace App\Filament\Resources\ExamSets\Pages;

use App\Filament\Resources\ExamSets\ExamSetResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditExamSet extends EditRecord
{
    protected static string $resource = ExamSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
