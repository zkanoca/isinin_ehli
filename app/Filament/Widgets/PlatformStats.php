<?php

namespace App\Filament\Widgets;

use App\Enums\TipStatus;
use App\Enums\UserRole;
use App\Models\Tip;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class PlatformStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $providers = User::query()->where('role', UserRole::Provider)->count();
        $listed = User::query()->listedProviders()->count();
        $customers = User::query()->where('role', UserRole::Customer)->count();
        $newThisWeek = User::query()->where('created_at', '>=', now()->subWeek())->count();
        $confirmedTotal = (float) Tip::query()->where('status', TipStatus::Confirmed)->sum('amount');
        $pending = Tip::query()->where('status', TipStatus::Pending)->count();

        return [
            Stat::make('Hizmet veren', Number::format($providers, locale: 'tr'))
                ->description($listed.' tanesi listede'),
            Stat::make('Hizmet alan', Number::format($customers, locale: 'tr'))
                ->description('Son 7 günde '.$newThisWeek.' yeni üye'),
            Stat::make('Onaylı bahşiş', Number::currency($confirmedTotal, 'TRY', 'tr'))
                ->description($pending > 0 ? $pending.' ödeme bekleniyor' : 'Bekleyen ödeme yok')
                ->color($pending > 0 ? 'warning' : 'success'),
        ];
    }
}
