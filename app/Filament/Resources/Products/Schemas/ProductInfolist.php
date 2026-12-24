<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('name')->label('اسم المنتج'),
                TextEntry::make('category.name')->label('الصنف')->badge(),
                TextEntry::make('quantity')->label('الكمية'),
                TextEntry::make('price')
                    ->label('السعر')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2)),
                TextEntry::make('description')
                    ->label('وصف المنتج')
                    ->placeholder('لا يوجد وصف')
                    ->columnSpanFull(),
            ]);
    }
}
