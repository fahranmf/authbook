<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Widgets\ChartWidget;

class BooksStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Books Status Overview';
    

    protected function getData(): array
    {
        $available = Book::where('status', 'available')->count();
        $borrowed  = Book::where('status', 'borrowed')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Books Status',
                    'data' => [$available, $borrowed],
                    'backgroundColor' => [
                        '#10B981', 
                        '#F59E0B', 
                    ],
                ],
            ],
            'labels' => ['Available', 'Borrowed'],
        ];
    }

    protected function getType(): string
    {
        return 'pie'; // support: pie, bar, line, doughnut
    }
}
