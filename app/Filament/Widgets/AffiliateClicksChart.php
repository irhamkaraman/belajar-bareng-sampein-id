<?php

namespace App\Filament\Widgets;

use App\Models\AffiliateClick;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class AffiliateClicksChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Grafik Klik Afiliasi (30 Hari Terakhir)';

    protected function getData(): array
    {
        $startDate = now()->subDays(29)->startOfDay();

        $rows = AffiliateClick::query()
            ->select(DB::raw('DATE(created_at) as click_date'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('click_date')
            ->pluck('total', 'click_date');

        $labels = [];
        $data = [];

        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::parse($startDate)->addDays($i);
            $dateKey = $date->format('Y-m-d');
            $labels[] = $date->format('d M');
            $data[] = (int) ($rows[$dateKey] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Klik Afiliasi',
                    'data' => $data,
                    'borderColor' => '#6D28D9',
                    'backgroundColor' => 'rgba(109, 40, 217, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
