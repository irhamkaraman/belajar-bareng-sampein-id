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

        if (! empty($payload['web_url'])) {
            $needsFetch = empty($payload['title'])
                || empty($payload['description'])
                || (empty($payload['image_path']) && empty($payload['meta_image_url']));

            if ($needsFetch) {
                $meta = app(AffiliateMetaService::class)->fetchMetadata((string) $payload['web_url']);
                $payload['title'] = ! empty($payload['title']) ? $payload['title'] : ($meta['title'] ?? 'Promo Belajar');
                $payload['description'] = ! empty($payload['description']) ? $payload['description'] : $meta['description'];
                $payload['meta_image_url'] = ! empty($payload['meta_image_url']) ? $payload['meta_image_url'] : $meta['image_url'];
                $payload['android_url'] = ! empty($payload['android_url']) ? $payload['android_url'] : $meta['android_url'];
                $payload['ios_url'] = ! empty($payload['ios_url']) ? $payload['ios_url'] : $meta['ios_url'];
            }
        }

        return $payload;
    }

    protected function afterCreate(): void
    {
        AffiliateLinkResource::syncTargets($this->record, $this->targetData);
    }
}
