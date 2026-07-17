<?php

namespace App\Filament\Resources\Documents\Schemas;

//use Illuminate\Support\Str;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\MarkdownEditor;
// use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
// use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
//use Filament\Schemas\Components\Utilities\Set;
//use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
//use App\Models\Document;


class DocumentForm
{
    public static function configure(Schema $form): Schema
    {
        return $form->components([
            Tabs::make('Tabs')->tabs([
                Tab::make('Метаданные документа')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('Название')
                                ->placeholder('Пользовательское соглашение')
                                ->required()
                                ->maxLength(255),
                                // ->live(onBlur: true)
                                // ->afterStateUpdated(function (string $operation, $state, Set $set) {
                                //     if ($operation === 'create') {
                                //         $set('slug', Str::slug($state));
                                //         $set('slug', Str::slug($state) . '.md');
                                //     }
                                // }),
                            TextInput::make('metadata'),
                            DateTimePicker::make('date_create')->label('Дата создания')->default(date('d.m.Y H:i:s')),
                            TextInput::make('slug')
                                ->label('URL ссылка')
                                ->placeholder('e.g: terms_of_use')
                                ->hint('текст латиницей без пробелов')
                                ->required()
                        ])
                    ]),
                Tab::make('Содержимое документа')
                    ->schema([
                        Textarea::make('description')
                            ->label('Описание')
                            ->placeholder('Краткое описание...')
                            ->maxLength(200)
                            ->columnSpanFull(),                
                        MarkdownEditor::make('content')
                            ->placeholder('Текст документа...')
                            ->required()
                            ->columnSpanFull(),
                        Toggle::make('is_published')->label('опубликовать')->required()
                    ])
            ])
        ])->columns(1);
    }
}
