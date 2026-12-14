<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->disabledOn('edit'),
                RichEditor::make('value')
                    ->columnSpanFull(),
            ]);
    }
}
