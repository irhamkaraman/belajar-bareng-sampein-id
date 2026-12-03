<?php

namespace App\Filament\Widgets;

use App\Models\AffiliateClick;
use App\Models\Attempt;
use App\Models\ExamSet;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SampeinStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $attemptsToday = Attempt::query()
            ->whereDate('created_at', today())
            ->count();

        $totalAttempts = Attempt::query()->count();

        $clicksToday = AffiliateClick::query()
            ->whereDate('created_at', today())
            ->count();

        $totalClicks = AffiliateClick::query()->count();

        $publishedExamSets = ExamSet::query()->published()->count();

        return [
            Stat::make('Pengerjaan Hari Ini', number_format($attemptsToday))
                ->description("Total keseluruhan: {$totalAttempts}")
                ->color('primary'),
            Stat::make('Total Klik Afiliasi', number_format($totalClicks))
                ->description("Hari ini: {$clicksToday} klik")
                ->color('warning'),
            Stat::make('Paket Soal Terbit', number_format($publishedExamSets))
                ->description('Siap dikerjakan siswa')
                ->color('success'),
        ];
    }
}
