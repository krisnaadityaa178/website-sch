<?php

namespace App\Filament\Widgets;

use App\Models\Information;
use App\Models\Agenda;
use App\Models\Feedback;
use App\Models\Staff;
use App\Models\Gallery;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Informasi', Information::count())
                ->description('Total berita & informasi')
                ->descriptionIcon('heroicon-o-newspaper')
                ->color('success')
                ->chart([7, 12, 9, 14, 16, 18, 20]),

            Stat::make('Agenda Mendatang', Agenda::upcoming()->count())
                ->description('Agenda yang akan datang')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('warning')
                ->chart([4, 6, 8, 5, 7, 9, 11]),

            Stat::make('Total Staff', Staff::active()->count())
                ->description('Staff aktif')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('primary'),

            Stat::make('Feedback Pending', Feedback::pending()->count())
                ->description('Menunggu tanggapan')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right')
                ->color('danger'),
        ];
    }
}