<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $products = Product::query();

        $value = (float) (clone $products)->selectRaw('COALESCE(SUM(price * quantity), 0) as total')->value('total');

        return [
            Stat::make('المنتجات', (clone $products)->count())
                ->icon(Heroicon::OutlinedCube)
                ->color('primary'),
            Stat::make('الأصناف', Category::count())
                ->icon(Heroicon::OutlinedSquares2x2),
            Stat::make('عدد المستخدمين', User::count())
                ->icon(Heroicon::OutlinedUsers),
            Stat::make('إجمالي القطع في المخزون', (int) (clone $products)->sum('quantity'))
                ->icon(Heroicon::OutlinedArchiveBox),
            Stat::make('قيمة المخزون', number_format($value, 2))
                ->icon(Heroicon::OutlinedBanknotes),
        ];
    }
}
