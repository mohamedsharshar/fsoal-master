<?php

namespace Modules\Adminpanel\Providers;
// namespace App\Providers\Filament;

use CactusGalaxy\FilamentAstrotomic\Facades\FilamentAstrotomic;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use CactusGalaxy\FilamentAstrotomic\FilamentAstrotomicTranslatablePlugin;
class AdminpanelPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('adminpanel')
            ->path('adminpanel')
            ->login()
            ->sidebarWidth('17rem')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                FilamentAstrotomicTranslatablePlugin::make(),
            ])
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearch(true)

            ->discoverResources(in: base_path('Modules/Adminpanel/Filament/Resources'), for: 'Modules\\Adminpanel\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Adminpanel/Filament/Pages'), for: 'Modules\\Adminpanel\\Filament\\Pages')


            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Adminpanel/Filament/Widgets'), for: 'Modules\\Adminpanel\\Filament\\Widgets')

            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->databaseNotifications()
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
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme('resources/css/app.css');
    }
}
