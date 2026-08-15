<?php

namespace App\Filament\Resources\Transactions\Tables;

use App\Models\Transaction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('category.image'),
                TextColumn::make('category.name')
                    ->description(fn(Transaction $record): string => $record->name)
                    ->label('Transaksi')
                    ->searchable(),
                IconColumn::make('category.is_expense')
                    ->label('Pengeluaran')
                    ->trueIcon(Heroicon::ArrowUpCircle)
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->falseIcon(Heroicon::ArrowDownCircle)
                    ->boolean(),
                TextColumn::make('date_transaction')
                    ->date()
                    ->label('Tanggal')
                    ->sortable(),
                TextColumn::make('amount')
                    ->numeric()
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
