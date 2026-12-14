<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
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
                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('theme')
                    ->options([
                        'Desertification Control' => 'Desertification Control',
                        'Dryland Agriculture' => 'Dryland Agriculture',
                        'Water Resources' => 'Water Resources',
                        'Climate Change Adaptation' => 'Climate Change Adaptation',
                        'Renewable Energy' => 'Renewable Energy',
                        'Livelihoods & Pastoralism' => 'Livelihoods & Pastoralism',
                        'Biodiversity & Ecology' => 'Biodiversity & Ecology',
                        'Other' => 'Other',
                    ]),
                Select::make('status')
                    ->options([
                        'ongoing' => 'Ongoing',
                        'completed' => 'Completed',
                        'upcoming' => 'Upcoming',
                    ])
                    ->required()
                    ->default('ongoing'),
                TextInput::make('funder'),
                FileUpload::make('featured_image')
                    ->image()
                    ->directory('projects'),
                Textarea::make('summary')
                    ->rows(3)
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
                Select::make('partners')
                    ->relationship('partners', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->columnSpanFull(),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                Toggle::make('is_featured'),
            ]);
    }
}
