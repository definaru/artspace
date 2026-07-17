<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\User;
use Carbon\Carbon;
Carbon::setLocale('ru');


class UsersTable
{
    public static function configure(Table $table): Table
    {
        $list = User::getStatus();
        return $table
            ->columns([
                TextColumn::make('name')->label('Имя')
                    ->searchable(),
                TextColumn::make('email')->label('E-mail')
                    ->searchable(),
                TextColumn::make('email_verified_at')->label('Статус')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $list[$state])
                    ->color(fn (string $state): string => match ($state) {
                        '1' => 'success',
                        '2' => 'danger',
                        '10' => 'warning'
                    }),
                TextColumn::make('uuid')->label('ID клиента')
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
