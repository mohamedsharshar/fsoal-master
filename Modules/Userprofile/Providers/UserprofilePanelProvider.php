<?php

namespace Modules\Userprofile\Providers;
// namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Admin\Filament\Resources\RoleResource;
use Modules\Userprofile\Filament\Resources\TutorActiveResource;

class UserprofilePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('userprofile')
            ->path('userprofile')
            ->login()
            ->sidebarWidth('17rem')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearch(true)

            ->discoverResources(in: base_path(path: 'Modules/Userprofile/Filament/Resources'), for: 'Modules\\Userprofile\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Userprofile/Filament/Pages'), for: 'Modules\\Userprofile\\Filament\\Pages')


            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Userprofile/Filament/Widgets'), for: 'Modules\\Userprofile\\Filament\\Widgets')

            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->databaseNotifications()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
