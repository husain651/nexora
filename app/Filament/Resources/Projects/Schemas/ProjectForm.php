<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->maxLength(255)
                    ->required(),
                Select::make('status')
                    ->options([
                        'planning' => 'Planning',
                        'in_progress' => 'In progress',
                        'in_review' => 'In review',
                        'completed' => 'Completed',
                        'on_hold' => 'On hold',
                        'cancelled' => 'Cancelled',
                    ])
                    ->required()
                    ->default('planning'),
                Select::make('priority')
                    ->options([
                        'low' => 'Low',
                        'normal' => 'Normal',
                        'high' => 'High',
                        'urgent' => 'Urgent',
                    ])
                    ->required()
                    ->default('normal'),
                TextInput::make('progress')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0),
                TextInput::make('budget')
                    ->numeric()
                    ->prefix('Rs.'),
                DatePicker::make('deadline'),
            ]);
    }
}
