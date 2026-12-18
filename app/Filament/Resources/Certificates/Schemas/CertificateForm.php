<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CertificateForm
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
                TextInput::make('issuer')
                    ->required(),
                FileUpload::make('issuer_logo')
                    ->disk('public')
                    ->directory('issuers')
                    ->image()
                    ->maxSize(1024),
                Select::make('category')
                    ->options([
                        'web' => 'Web',
                        'mobile' => 'Mobile',
                        'cloud' => 'Cloud',
                        'ai' => 'AI',
                        'language' => 'Language',
                        'organization' => 'Organization',
                        'other' => 'Other',
                    ])
                    ->required()
                    ->default('web'),
                DatePicker::make('issue_date')
                    ->required(),
                DatePicker::make('expiry_date'),
                TextInput::make('credential_id'),
                TextInput::make('credential_url')
                    ->url(),
                FileUpload::make('image')
                    ->disk('public')
                    ->directory('certificates')
                    ->image()
                    ->maxSize(5120)
                    ->required(),
                FileUpload::make('pdf')
                    ->disk('public')
                    ->directory('certificates/pdfs')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240),
                TagsInput::make('skills')
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                Toggle::make('featured')
                    ->default(false),
                Toggle::make('is_published')
                    ->default(true),
            ]);
    }
}
