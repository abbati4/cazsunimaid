<?php

namespace App\Filament\Resources\Publications\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('authors'),
                TextInput::make('year')
                    ->numeric()
                    ->minValue(1980)
                    ->maxValue(2100),
                TextInput::make('journal'),
                Select::make('type')
                    ->options([
                        'journal_article' => 'Journal Article',
                        'conference_paper' => 'Conference Paper',
                        'book_chapter' => 'Book Chapter',
                        'report' => 'Technical Report',
                        'policy_brief' => 'Policy Brief',
                    ])
                    ->required()
                    ->default('journal_article'),
                Textarea::make('abstract')
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('link')
                    ->url(),
                FileUpload::make('file')
                    ->directory('publications')
                    ->acceptedFileTypes(['application/pdf']),
            ]);
    }
}
