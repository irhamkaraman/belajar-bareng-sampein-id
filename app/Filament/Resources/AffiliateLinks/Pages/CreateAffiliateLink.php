<?php

namespace App\Filament\Resources\AffiliateLinks\Pages;

use App\Filament\Resources\AffiliateLinks\AffiliateLinkResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;

class CreateAffiliateLink extends CreateRecord
{
    protected static string $resource = AffiliateLinkResource::class;

    /** @var array<string, mixed> */
    protected array $targetData = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->targetData = Arr::only($data, ['target_level_ids', 'target_grade_ids', 'target_subject_ids']);

        return Arr::except($data, ['target_level_ids', 'target_grade_ids', 'target_subject_ids']);
    }

    protected function afterCreate(): void
    {
        AffiliateLinkResource::syncTargets($this->record, $this->targetData);
    }
}
