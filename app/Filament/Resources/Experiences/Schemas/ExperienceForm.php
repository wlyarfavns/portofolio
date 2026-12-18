<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('company')
                    ->required(),
                TextInput::make('logo'),
                TextInput::make('role')
                    ->required(),
                TextInput::make('kind')
                    ->required()
                    ->default('internship'),
                TextInput::make('period')
                    ->required(),
                DatePicker::make('started_at'),
                DatePicker::make('ended_at'),
                Textarea::make('summary')
                    ->columnSpanFull(),
                Textarea::make('contribution')
                    ->columnSpanFull(),
                Textarea::make('tech')
                    ->columnSpanFull(),
                Toggle::make('is_current')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
