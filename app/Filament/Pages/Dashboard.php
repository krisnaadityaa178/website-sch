<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.dashboard';

    protected static ?string $title = 'Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\StatsOverviewWidget::class,
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            \App\Filament\Widgets\LatestInformationWidget::class,
            \App\Filament\Widgets\UpcomingAgendasWidget::class,
            \App\Filament\Widgets\PendingFeedbackWidget::class,
        ];
    }

    public function getWidgets(): array
    {
        return [
            ...$this->getHeaderWidgets(),
            ...$this->getFooterWidgets(),
        ];
    }
}