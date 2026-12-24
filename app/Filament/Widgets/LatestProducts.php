<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestProducts extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('آخر المنتجات المضافة')
            ->query(
                Product::query()
                    ->with('category')
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                TextColumn::make('name')->label('اسم المنتج'),
                TextColumn::make('category.name')->label('الصنف')->badge(),
                TextColumn::make('quantity')->label('الكمية'),
                TextColumn::make('price')
                    ->label('السعر')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 2)),
            ])
            ->paginated(false)
            ->emptyStateHeading('لا توجد منتجات حتى الآن');
    }
}
