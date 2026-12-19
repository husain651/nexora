<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStatsWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Business overview';

    protected function getStats(): array
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $revenue = Invoice::query()
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$monthStart, $monthEnd])
            ->sum('amount');
        $outstanding = Invoice::query()
            ->whereIn('status', ['sent', 'overdue'])
            ->sum('amount');

        return [
            Stat::make('Revenue this month', 'Rs. ' . number_format((float) $revenue)),
            Stat::make('Customers', Customer::query()->where('status', '!=', 'archived')->count()),
            Stat::make('Active projects', Project::query()->whereNotIn('status', ['completed', 'cancelled'])->count()),
            Stat::make('Outstanding payments', 'Rs. ' . number_format((float) $outstanding)),
        ];
    }
}
