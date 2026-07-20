<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\Order;
use Carbon\Carbon;
Carbon::setLocale('ru');

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        $list = Order::getStatusText();
        return $table
            ->columns([
                TextColumn::make('order_num')->label('№ Заказа')
                    ->formatStateUsing(fn (string $state): string => '#'.$state)
                    ->searchable(),
                TextColumn::make('price')
                    ->formatStateUsing(fn (string $state): string => number_format($state, 2).' ₽')
                    ->label('Стоимость'),
                TextColumn::make('user.name') // customer
                    ->label('Клиент'),
                TextColumn::make('status')->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $list[$state])
                    ->color(fn (string $state): string => match ($state) {
                        '1' => 'warning',
                        '2' => 'danger',
                        '3' => 'success'
                    }),
                TextColumn::make('service_id')->label('Товар')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),                    
                TextColumn::make('created_at')->label('Дата создания')
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => Carbon::parse($state)->isoformat('D MMMM Y / HH:mm'))
                    ->toggleable(isToggledHiddenByDefault: true)
            ])
            ->filters([
                //
            ])
            ->recordActions([
                DeleteAction::make(),
                EditAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
