<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\DateTimePicker;
use Ramsey\Uuid\Uuid;
use Filament\Support\Icons\Heroicon;
use App\Models\Goods;


class ProductsForm
{

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('title')
                        ->label('Название')
                        ->placeholder('Товар \ мастер-класс')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('article')
                        ->label('Артикул')
                        ->placeholder('Номер артикла')
                        ->required()
                        ->maxLength(255)
                        ->hint('можно указать произвольно напр.: "A-S100..." и т.д.')->default('A-S100'.date('d').substr(time(), 5)),
                    TextInput::make('barcode')
                        ->label('Баркод')
                        ->placeholder('указан на штрих-коде...')
                        ->maxLength(100), 
                    Textarea::make('description')
                        ->label('Описание')
                        ->placeholder('Краткое описание...')
                        ->maxLength(200)
                        ->columnSpanFull(),  
                    TextInput::make('metadata')
                        ->label('Мета-данные')
                        ->placeholder('id metadata')
                        ->default(Uuid::uuid7()->toString()),
                    Radio::make('type')
                        ->required()
                        ->label('Тип продаж')
                        ->hint('Выбрать "Услуги", если это мастер-класс')
                        ->options(Goods::getTypeMarket())
                        ->inline(),
                    Grid::make()->schema([  
                        TextInput::make('sale')
                            ->label('Скидка')
                            ->placeholder('0')
                            ->numeric()
                            ->minValue(1)
                            ->hint('в процентах')
                            ->suffix('%'),
                        TextInput::make('promo')
                            ->label('Promo-код')
                            ->placeholder('ART2026')
                            ->hint('даёт скидку')
                            ->suffixIcon(Heroicon::Ticket)
                    ])
                ]),
                Section::make()->schema([
                    Grid::make()->schema([
                        TextInput::make('price')
                            ->required()
                            ->label('Стоимость')
                            ->placeholder('1900')
                            ->numeric()->inputMode('decimal')
                            ->hint('(сумма в рублях)')
                            ->suffix('₽'),
                        TextInput::make('quantity')
                            ->required()
                            ->label('Количество')
                            ->placeholder('Минимум число 1')
                            ->numeric()->minValue(1)
                            ->hint('мест или товара')
                            ->suffix('шт.')
                    ]),
                    TextInput::make('duration')
                        ->label('Продолжительность')
                        ->placeholder('0')
                        ->numeric()
                        ->hint('в минутах (1час = 60 минутам)')
                        ->suffixIcon(Heroicon::Clock),
                    FileUpload::make('image')
                        ->label('Фотография')
                        ->image()
                        ->imageEditor()
                        ->hint('изображение товара или услуги')
                        ->imageEditorAspectRatioOptions([
                            '16:9',
                            '9:16',
                            '4:3',
                            '1:1',
                        ]),
                    Select::make('status')
                        ->label('Статус доступности')
                        ->options(Goods::getStatusText())
                        ->default('1'),
                        // ->options(User::query()->pluck('name', 'id'))
                        // ->searchable()
                    Radio::make('age')
                        ->label('Возрастная категория')
                        ->options(Goods::getAge())->inline(),
                    Grid::make()->schema([
                        DateTimePicker::make('event_datetime')
                            ->label('Время начало мероприятия')
                            ->seconds(false),                           
                        DateTimePicker::make('due_pay')
                            ->label('Время')
                            ->format('Y-m-d\TH:i')
                            ->hint('доступность платежа')
                            ->seconds(false)
                    ])
                ])
            ]);
    }
}
