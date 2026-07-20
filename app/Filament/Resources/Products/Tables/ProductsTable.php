<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Goods;


class ProductsTable
{
    public static function configure(Table $table): Table
    {
        $list = Goods::getStatusText();
        $type = Goods::getTypeMarket();
        $age = Goods::getAge();
        return $table
            ->columns([
                TextColumn::make('article')->label('Артикул')
                    ->searchable(),
                TextColumn::make('title')->label('Название')
                    ->searchable(),
                TextColumn::make('price')->label('Цена')
                    ->formatStateUsing(fn (string $state): string => number_format($state, 2).' ₽'),
                TextColumn::make('status')->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $list[$state])
                    ->color(fn (string $state): string => match ($state) {
                        '3' => 'gray',
                        '2' => 'warning',
                        '1' => 'success',
                        '4' => 'danger',
                    }),
                TextColumn::make('type')->label('Тип продаж')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => $type[$state])
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('age')->label('Возраст')
                    ->formatStateUsing(fn (string $state): string => $age[$state])
                    ->color(fn (string $state): string => match ($state) {
                        'children' => 'info',
                        'adults' => 'danger',
                    })->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('Детские')
                    ->query(fn (Builder $query): Builder => $query->where('age', 'children')),
                Filter::make('Взрослые')
                    ->query(fn (Builder $query): Builder => $query->where('age', 'adults')),
                Filter::make('Товары')
                    ->query(fn (Builder $query): Builder => $query->where('type', 'product')),
                Filter::make('Услуги')
                    ->query(fn (Builder $query): Builder => $query->where('type', 'service')),
            ])
            ->filtersTriggerAction(fn (Action $action) => $action->button()->label('Фильтр'))
            ->filtersRemoveAllAction(fn (Action $action) => $action->tooltip('Очистить фильтр'))
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
