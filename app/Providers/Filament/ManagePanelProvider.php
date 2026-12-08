<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ManagePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('manage')
            ->path('cms/admin')
            ->brandName('Svei Portofolio')
            ->brandLogo(asset('assets/img/logo.svg'))
            ->brandLogoHeight('2rem')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->profile(\App\Filament\Pages\Auth\Account::class)
            ->multiFactorAuthentication([
                \Filament\Auth\MultiFactor\App\AppAuthentication::make(),
            ])
            ->darkMode(false)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->renderHook(
                \Filament\View\PanelsRenderHook::HEAD_END,
                fn () => '<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,300..800&display=swap" rel="stylesheet"><style>
.fi-body{background:#F8F8F5 !important;color:#141414}
.fi-body,body{font-family:\'Bricolage Grotesque\',ui-sans-serif,system-ui,sans-serif !important}
h1,h2,h3,.fi-header-heading{text-transform:uppercase;letter-spacing:-0.02em}
.fi-simple-page{border:2px solid currentColor !important;border-radius:0 !important;background:#F8F8F5 !important;padding:2rem !important;box-shadow:8px 8px 0 0 currentColor}
.fi-btn{border:2px solid currentColor !important;border-radius:0 !important}
.fi-input-wrp{border:2px solid currentColor !important;border-radius:0 !important;box-shadow:none !important;background:#fff !important}
.fi-input-wrp:focus-within{border-color:#FEA201 !important;box-shadow:0 0 0 2px #FEA201 !important}
.fi-section,.fi-ta,.fi-modal-window,.fi-dropdown-panel,.fi-card,.fi-wi-stats-overview-stat{border:2px solid currentColor !important;border-radius:0 !important}
input,button,select,textarea{border-radius:0 !important}
@media (max-width:640px){.fi-simple-page{padding:1.25rem !important;box-shadow:6px 6px 0 0 currentColor}.fi-simple-layout{padding-inline:1rem}}
</style>'
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsOverview::class,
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
