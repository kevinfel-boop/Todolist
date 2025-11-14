<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\User;
use App\Models\Comment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogOverview extends BaseWidget
{
    // Supprimez toutes les propriétés statiques problématiques
    // et utilisez seulement les méthodes

    protected function getStats(): array
    {
        return [
            $this->getPostsStat(),
            $this->getUsersStat(),
            $this->getCommentsStat(),
            $this->getEngagementStat(),
        ];
    }

    protected function getPostsStat(): Stat
    {
        $totalPosts = Post::count();
        $growth = $this->calculateGrowth(Post::class);

        return Stat::make('Articles', $totalPosts)
            ->description($this->getGrowthDescription($growth, 'ce mois'))
            ->descriptionIcon($this->getGrowthIcon($growth))
            ->descriptionColor($this->getGrowthColor($growth))
            ->color('primary')
            ->chart($this->getWeeklyData(Post::class))
            ->extraAttributes([
                'class' => 'cursor-pointer hover:shadow-lg transition-shadow duration-300',
            ]);
    }

    protected function getUsersStat(): Stat
    {
        $totalUsers = User::count();
        $usersThisWeek = User::where('created_at', '>=', now()->subWeek())->count();

        return Stat::make('Utilisateurs', $totalUsers)
            ->description($usersThisWeek . ' nouveaux cette semaine')
            ->descriptionIcon('heroicon-m-user-plus')
            ->descriptionColor('success')
            ->color('success')
            ->chart($this->getWeeklyData(User::class));
    }

    protected function getCommentsStat(): Stat
    {
        $totalComments = Comment::count();
        $commentsToday = Comment::whereDate('created_at', today())->count();

        return Stat::make('Commentaires', $totalComments)
            ->description($commentsToday . ' aujourd\'hui')
            ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis')
            ->descriptionColor('warning')
            ->color('warning')
            ->chart($this->getWeeklyData(Comment::class));
    }

    protected function getEngagementStat(): Stat
    {
        $postsWithComments = Post::has('comments')->count();
        $totalPosts = Post::count();

        $engagementRate = $totalPosts > 0 ? ($postsWithComments / $totalPosts) * 100 : 0;
        $avgComments = Post::withCount('comments')->has('comments')->avg('comments_count') ?? 0;

        return Stat::make('Engagement', round($engagementRate, 1) . '%')
            ->description(round($avgComments, 1) . ' cmts/article')
            ->descriptionIcon('heroicon-m-heart')
            ->descriptionColor('danger')
            ->color('danger')
            ->chart($this->getEngagementChartData());
    }

    protected function calculateGrowth(string $model): float
    {
        $currentMonth = $model::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $lastMonth = $model::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();

        if ($lastMonth === 0) {
            return $currentMonth > 0 ? 100.0 : 0.0;
        }

        return round(($currentMonth - $lastMonth) / $lastMonth * 100, 1);
    }

    protected function getGrowthDescription(float $growth, string $period): string
    {
        if ($growth > 0) {
            return "+{$growth}% {$period}";
        } elseif ($growth < 0) {
            return "{$growth}% {$period}";
        } else {
            return "Stable {$period}";
        }
    }

    protected function getGrowthIcon(float $growth): string
    {
        if ($growth > 0) {
            return 'heroicon-m-arrow-trending-up';
        } elseif ($growth < 0) {
            return 'heroicon-m-arrow-trending-down';
        } else {
            return 'heroicon-m-minus';
        }
    }

    protected function getGrowthColor(float $growth): string
    {
        if ($growth > 0) {
            return 'success';
        } elseif ($growth < 0) {
            return 'danger';
        } else {
            return 'gray';
        }
    }

    protected function getWeeklyData(string $model): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data[] = $model::whereDate('created_at', $date)->count();
        }
        return $data;
    }

    protected function getEngagementChartData(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $posts = Post::whereDate('created_at', $date)->count();
            $comments = Comment::whereDate('created_at', $date)->count();

            $rate = $posts > 0 ? ($comments / $posts) * 100 : 0;
            $data[] = round($rate, 1);
        }
        return $data;
    }
}
