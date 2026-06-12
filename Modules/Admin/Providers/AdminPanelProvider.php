<?php

namespace Modules\Admin\Providers;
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
use Illuminate\Support\Facades\Blade;
use Modules\Userprofile\Filament\Resources\TutorActiveResource;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('A_ms_admin')
            ->path('A_ms_admin')
            ->login()
            ->default()

            ->colors([
                'primary' => '#7A57D9',
                'black' => '#000'
            ])


            /***************************************** */
            ->renderHook(
                'panels::sidebar.nav.end',
                function () {
                    $panelId = filament()->getId();
                    $logoutUrl = route("filament.{$panelId}.auth.logout");

                    return Blade::render('
            <div class="fi-sidebar-nav-item mt-auto pt-4 border-t border-gray-200 dark:border-gray-700">
                <form method="POST" action="' . $logoutUrl . '">
                    @csrf
                    <button type="submit"
                        class="group flex items-center gap-3 w-full px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 rounded-lg transition-colors"
                        title="تسجيل الخروج"
                    >
                        <!-- Larger Icon -->
                        <svg class="w-6 h-6 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                        </svg>

                        <!-- يظهر فقط إذا الـ sidebar مفتوح -->
                        <span 
                            x-show="$store.sidebar.isOpen" 
                            x-transition:enter="lg:transition lg:delay-100"
                            x-transition:enter-start="opacity-0" 
                            x-transition:enter-end="opacity-100"
                            class="fi-sidebar-item-label flex-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200"
                        >
                            تسجيل الخروج
                        </span>
                    </button>
                </form>
            </div>
        ');
                }
            )

            /************************************* */


            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearch(true)
            ->databaseNotifications()

            ->discoverResources(in: base_path(path: 'Modules/Admin/Filament/Resources'), for: 'Modules\\Admin\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Adminpanel/Filament/Resources'), for: 'Modules\\Adminpanel\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Booking/Filament/Resources'), for: 'Modules\\Booking\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Communication/Filament/Resources'), for: 'Modules\\Communication\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Community/Filament/Resources'), for: 'Modules\\Community\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Competition/Filament/Resources'), for: 'Modules\\Competition\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Notification/Filament/Resources'), for: 'Modules\\Notification\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Payment/Filament/Resources'), for: 'Modules\\Payment\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Userauth/Filament/Resources'), for: 'Modules\\Userauth\\Filament\\Resources')
            ->discoverResources(in: base_path(path: 'Modules/Userprofile/Filament/Resources'), for: 'Modules\\Userprofile\\Filament\\Resources')


            ->discoverPages(in: base_path('Modules/Admin/Filament/Pages'), for: 'Modules\\Admin\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Adminpanel/Filament/Pages'), for: 'Modules\\Adminpanel\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Booking/Filament/Pages'), for: 'Modules\\Booking\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Communication/Filament/Pages'), for: 'Modules\\Communication\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Community/Filament/Pages'), for: 'Modules\\Community\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Competition/Filament/Pages'), for: 'Modules\\Competition\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Notification/Filament/Pages'), for: 'Modules\\Notification\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Payment/Filament/Pages'), for: 'Modules\\Payment\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Userauth/Filament/Pages'), for: 'Modules\\Userauth\\Filament\\Pages')
            ->discoverPages(in: base_path(path: 'Modules/Userprofile/Filament/Pages'), for: 'Modules\\Userprofile\\Filament\\Pages')


            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->discoverWidgets(in: base_path('Modules/Admin/Filament/Widgets'), for: 'Modules\\Admin\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Adminpanel/Filament/Widgets'), for: 'Modules\\Adminpanel\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Booking/Filament/Widgets'), for: 'Modules\\Booking\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Communication/Filament/Widgets'), for: 'Modules\\Communication\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Community/Filament/Widgets'), for: 'Modules\\Community\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Competition/Filament/Widgets'), for: 'Modules\\Competition\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Notification/Filament/Widgets'), for: 'Modules\\Notification\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Payment/Filament/Widgets'), for: 'Modules\\Payment\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Userauth/Filament/Widgets'), for: 'Modules\\Userauth\\Filament\\Widgets')
            ->discoverWidgets(in: base_path(path: 'Modules/Userprofile/Filament/Widgets'), for: 'Modules\\Userprofile\\Filament\\Widgets')

            ->widgets([
                Widgets\AccountWidget::class,
                //Widgets\FilamentInfoWidget::class,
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
            ->authMiddleware([
                Authenticate::class,
            ])
            ->databaseNotifications()

            ->brandName(env('APP_NAME', ''))
            ->brandLogo(asset('uploads/logo.png'))
            ->brandLogoHeight('3rem')
            ->darkMode(false)
            ->brandName(env('APP_NAME', ''))
            ->brandLogo(asset('uploads/logo.png'))
            ->brandLogoHeight('3rem')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
            ->navigationItems([
                NavigationItem::make('tutors_seniorities')
                    ->label(fn() => __('ms_lang.manage_seniority_levels'))
                    ->url(fn() => TutorActiveResource::getUrl('seniorities'))
                    ->icon('heroicon-o-rectangle-stack')
                    ->group(fn() => __('ms_lang.user_management')),
            ])
            ->viteTheme('resources/css/app.css')
        ;
    }
}
