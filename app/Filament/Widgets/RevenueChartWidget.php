<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected ?string $heading = 'Revenue overview';

    protected ?string $description = 'Collected invoice payments over the last six months.';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $labels = [];
        $values = [];
        $month = now()->startOfMonth();

        foreach (range(5, 0) as $monthsAgo) {
            $periodStart = $month->copy()->subMonths($monthsAgo);
            $periodEnd = $periodStart->copy()->endOfMonth();

            $labels[] = $periodStart->format('M');
            $values[] = (float) Invoice::query()
                ->where('status', 'paid')
                ->whereBetween('paid_at', [$periodStart, $periodEnd])
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Revenue (Rs.)',
                    'data' => $values,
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
