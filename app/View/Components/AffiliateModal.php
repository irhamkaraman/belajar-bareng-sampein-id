<?php

namespace App\View\Components;

use App\Models\AffiliateLink;
use App\Models\Attempt;
use App\Models\ExamSet;
use App\Models\Setting;
use App\Services\AffiliateSelector;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class AffiliateModal extends Component
{
    private ?bool $gateEnabled = null;

    /** @var Collection<int, AffiliateLink>|null */
    private ?Collection $resolvedLinks = null;

    /**
     * @param  Collection<int, AffiliateLink>|null  $links
     */
    public function __construct(
        private readonly AffiliateSelector $affiliateSelector,
        public string $id = 'affiliate-modal',
        public ?ExamSet $examSet = null,
        public ?Attempt $attempt = null,
        public ?Collection $links = null,
        public string $heading = 'Rekomendasi Teman Belajar',
        public string $subtitle = 'Cek perlengkapan belajar pilihan di bawah ini sebelum melanjutkan.',
        public string $skipLabel = 'Lewati',
        public ?int $countdownSeconds = null,
        public ?string $continueFormId = null,
        public ?string $continueUrl = null,
        public ?string $unlockUrl = null,
        public bool $unlockOnAdClick = true,
    ) {}

    public function shouldRender(): bool
    {
        return $this->isGateEnabled() && $this->resolveLinks()->isNotEmpty();
    }

    public function render(): View
    {
        $resolvedCountdown = max(
            1,
            $this->countdownSeconds ?? Setting::getInt('affiliate_countdown_seconds', 15)
        );

        return view('components.affiliate-modal', [
            'displayLinks' => $this->resolveLinks(),
            'resolvedCountdown' => $resolvedCountdown,
        ]);
    }

    private function isGateEnabled(): bool
    {
        if ($this->gateEnabled === null) {
            $this->gateEnabled = Setting::getBool('affiliate_gate_enabled', true);
        }

        return $this->gateEnabled;
    }

    /**
     * @return Collection<int, AffiliateLink>
     */
    private function resolveLinks(): Collection
    {
        if ($this->resolvedLinks !== null) {
            return $this->resolvedLinks;
        }

        if (! $this->isGateEnabled()) {
            $this->resolvedLinks = collect();

            return $this->resolvedLinks;
        }

        if ($this->links !== null) {
            $this->resolvedLinks = $this->links;

            return $this->resolvedLinks;
        }

        $showCount = max(1, Setting::getInt('affiliate_show_count', 3));

        if ($this->examSet !== null) {
            $this->resolvedLinks = $this->affiliateSelector->selectForExamSet($this->examSet, $showCount);
        } else {
            $this->resolvedLinks = AffiliateLink::query()
                ->active()
                ->orderByDesc('priority')
                ->orderBy('sort_order')
                ->limit($showCount)
                ->get();
        }

        return $this->resolvedLinks;
    }
}
