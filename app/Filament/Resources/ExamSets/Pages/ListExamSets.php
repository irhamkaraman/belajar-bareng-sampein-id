<?php

namespace App\Filament\Resources\ExamSets\Pages;

use App\Filament\Resources\ExamSets\ExamSetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExamSets extends ListRecords
{
    protected static string $resource = ExamSetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
