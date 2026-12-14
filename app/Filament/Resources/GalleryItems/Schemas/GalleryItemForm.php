<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                FileUpload::make('image')
                    ->image()
                    ->required()
                    ->directory('gallery'),
                TextInput::make('album'),
                Textarea::make('caption')
                    ->rows(2)
                    ->columnSpanFull(),
            ]);
    }
}
