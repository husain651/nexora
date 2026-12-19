<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingDeadlinesWidget extends TableWidget
{
    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Upcoming deadlines')
            ->description('Your next project milestones.')
            ->query(
                Project::query()
                    ->with('customer')
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->whereNotNull('deadline')
                    ->whereDate('deadline', '>=', today())
                    ->orderBy('deadline')
                    ->limit(5),
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Project')
                    ->weight('medium'),
                TextColumn::make('customer.company')
                    ->label('Customer'),
                TextColumn::make('deadline')
                    ->date('M j')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->paginated(false);
    }
}
