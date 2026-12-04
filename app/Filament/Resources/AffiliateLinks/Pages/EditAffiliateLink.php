<?php

namespace App\Filament\Resources\AffiliateLinks\Pages;

use App\Filament\Resources\AffiliateLinks\AffiliateLinkResource;
use App\Services\AffiliateMetaService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditAffiliateLink extends EditRecord
{
    protected static string $resource = AffiliateLinkResource::class;

    /** @var array<string, mixed> */
    protected array $targetData = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $targets = $this->record->targets()->get();

        $data['target_level_ids'] = $targets->pluck('level_id')->filter()->unique()->values()->all();
        $data['target_grade_ids'] = $targets->pluck('grade_id')->filter()->unique()->values()->all();
        $data['target_subject_ids'] = $targets->pluck('subject_id')->filter()->unique()->values()->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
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

    protected function afterSave(): void
    {
        AffiliateLinkResource::syncTargets($this->record, $this->targetData);
    }
}
