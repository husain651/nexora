<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivityWidget extends TableWidget
{
    protected int | string | array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Recent activity')
            ->query(ActivityLog::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('description')
                    ->label('Activity')
                    ->wrap(),
                TextColumn::make('created_at')
                    ->label('When')
                    ->since()
                    ->alignEnd(),
            ])
            ->paginated(false);
    }
}
