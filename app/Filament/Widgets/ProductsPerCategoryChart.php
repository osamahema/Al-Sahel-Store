<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ProductsPerCategoryChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'المنتجات حسب الصنف';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'عدد المنتجات',
                    'data' => $categories->pluck('products_count')->all(),
                ],
            ],
            'labels' => $categories->pluck('name')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
