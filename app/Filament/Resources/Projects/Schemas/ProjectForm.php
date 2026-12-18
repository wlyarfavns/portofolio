<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set, $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('kind')
                    ->options([
                        'pkm' => 'PKM (UMKM)',
                        'internship' => 'Internship',
                        'course' => 'Course Project',
                        'personal' => 'Personal Project',
                    ])
                    ->required()
                    ->default('personal'),
                TextInput::make('role'),
                DatePicker::make('started_at'),
                DatePicker::make('ended_at'),
                Textarea::make('summary')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('problem')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('solution')
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('impact')
                    ->schema([
                        TextInput::make('label')->required(),
                        TextInput::make('value')->required(),
                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->columnSpanFull(),
                TagsInput::make('tech')
                    ->columnSpanFull(),
                TextInput::make('repo_url')
                    ->url(),
                TextInput::make('demo_url')
                    ->url(),
                FileUpload::make('cover')
                    ->disk('public')
                    ->directory('projects')
                    ->image()
                    ->maxSize(5120),
                FileUpload::make('gallery')
                    ->disk('public')
                    ->directory('projects/gallery')
                    ->image()
                    ->multiple()
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Toggle::make('featured')
                    ->default(false),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_published')
                    ->default(true),
            ]);
    }
}
