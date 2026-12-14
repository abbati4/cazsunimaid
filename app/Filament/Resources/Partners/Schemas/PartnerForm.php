<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('type')
                    ->options([
                        'ngo' => 'NGO / Non-profit',
                        'government' => 'Government Agency',
                        'international' => 'International Organization',
                        'academic' => 'Academic / Research Institution',
                        'private' => 'Private Sector',
                    ])
                    ->required()
                    ->default('ngo'),
                FileUpload::make('logo')
                    ->image()
                    ->directory('partners'),
                TextInput::make('website')
                    ->url(),
                TextInput::make('country'),
                RichEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
