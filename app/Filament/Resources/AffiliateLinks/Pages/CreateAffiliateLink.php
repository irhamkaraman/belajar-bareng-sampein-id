<?php

namespace App\Filament\Resources\AffiliateLinks\Pages;

use App\Filament\Resources\AffiliateLinks\AffiliateLinkResource;
use App\Services\AffiliateMetaService;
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

        $payload = Arr::except($data, ['target_level_ids', 'target_grade_ids', 'target_subject_ids']);

        if (empty($payload['image_path']) && empty($payload['meta_image_url']) && ! empty($payload['web_url'])) {
            $payload['meta_image_url'] = app(AffiliateMetaService::class)->fetchOgImage((string) $payload['web_url']);
        }

        return $payload;
    }

    protected function afterCreate(): void
    {
        AffiliateLinkResource::syncTargets($this->record, $this->targetData);
    }
}
