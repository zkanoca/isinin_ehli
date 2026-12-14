<?php

namespace App\Providers\Filament;

use App\Filament\Panel\Auth\Register;
use App\Filament\Panel\Pages\MyProfile;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * The members' panel: every signed-in member (customer or provider) manages
 * their profile, services, contact details and preferences here.
 */
class MemberPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('panel')
            ->path('panel')
            ->login()
            ->registration(Register::class)
            ->passwordReset()
            ->profile(isSimple: false)
            ->brandName('İşin Ehli')
            ->brandLogo(fn (): View => view('filament.brand'))
            ->brandLogoHeight('2.25rem')
            ->homeUrl(fn (): string => route('home'))
            ->favicon(asset('logo.png'))
            ->colors([
                'primary' => Color::hex('#047860'),
                'warning' => Color::Amber,
                'gray' => Color::Stone,
            ])
            ->font('Instrument Sans')
            ->navigationItems([
                NavigationItem::make('Hizmet verenler')
                    ->url(fn (): string => route('home'))
                    ->icon(Heroicon::OutlinedMagnifyingGlass)
                    ->sort(50),
                NavigationItem::make('Bahşiş gönder')
                    ->url(fn (): string => route('tip'))
                    ->icon(Heroicon::OutlinedHeart)
                    ->sort(60),
            ])
            ->discoverResources(in: app_path('Filament/Panel/Resources'), for: 'App\Filament\Panel\Resources')
            ->discoverPages(in: app_path('Filament/Panel/Pages'), for: 'App\Filament\Panel\Pages')
            ->pages([
                Dashboard::class,
                MyProfile::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Panel/Widgets'), for: 'App\Filament\Panel\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
