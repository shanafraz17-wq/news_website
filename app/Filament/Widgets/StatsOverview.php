<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Comment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Articles', Article::count())
                ->description('Total news published')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
            Stat::make('Today\'s News', Article::whereDate('published_at', now())->count())
                ->description('Published in last 24h')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('success'),
            Stat::make('Active Breaking', Article::where('is_breaking', true)->count())
                ->description('Currently scrolling')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('danger'),
            Stat::make('Pending Comments', Comment::where('status', 'pending')->count())
                ->description('Need moderation')
                ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis')
                ->color('warning'),
        ];
    }
}
