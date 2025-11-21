<?php

namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Author;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AllStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Books', Book::count())
                ->description('Semua buku di perpustakaan')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('primary'),

            Stat::make('Available Books', Book::where('status', 'available')->count())
                ->description('Buku yang bisa dipinjam')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Borrowed Books', Book::where('status', 'borrowed')->count())
                ->description('Sedang dipinjam pengguna')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Total Authors', Author::count())
                ->description('Jumlah penulis')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info'),
        ];
    }
}
