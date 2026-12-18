<?php

namespace App\Filament\Resources\Profiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('handle')
                    ->required()
                    ->default('willy.dev'),
                TextInput::make('role')
                    ->required(),
                TextInput::make('graduation_label'),
                FileUpload::make('avatar')
                    ->disk('public')
                    ->directory('profile')
                    ->image()
                    ->maxSize(2048),
                Textarea::make('summary')
                    ->rows(6)
                    ->columnSpanFull(),
                TextInput::make('city'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('domain'),
                TextInput::make('whatsapp_url')
                    ->url(),
                TextInput::make('availability_status')
                    ->required()
                    ->default('Open to work'),
                Toggle::make('is_available')
                    ->default(true),
                Toggle::make('verified')
                    ->default(true),
                FileUpload::make('resume_pdf')
                    ->disk('public')
                    ->directory('resume')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240),
            ]);
    }
}
