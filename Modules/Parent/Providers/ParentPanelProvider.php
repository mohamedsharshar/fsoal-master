<?php

namespace Modules\Parent\Providers;
// namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Admin\Filament\Resources\RoleResource;
use Modules\Parent\Filament\Pages\StudentStats;

class ParentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // dd($panel);
        return $panel
            ->id('Parent')
            ->path('parent')
            //->login()
            ->sidebarWidth('17rem')
            ->colors([
                'primary' => '#7A57D9',
            ])



            /***************************************** */
            ->renderHook(
                'panels::sidebar.nav.end',
                function () {
                    $panelId = filament()->getId();
                    $logoutUrl = route("filament.{$panelId}.auth.logout");

                    return Blade::render('
                                <div 
                                        class="fi-sidebar-nav-item mt-auto pt-4 border-t border-gray-200 dark:border-gray-700"
                                        style="direction: ' . (App::isLocale("ar") ? "ltr" : "rtl") . ';"
                                    >
                                        <form method="POST" action=" ' . $logoutUrl . '">
                                            @csrf
                                            <button type="submit"
                                                class="group flex items-center justify-between w-full px-3 py-3 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800 rounded-lg transition-colors"
                                                title="' . __("ms_lang.logout") . '"
                                            >
                                                <svg class="w-6 h-6 flex-shrink-0 text-gray-600 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-gray-100"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                                                </svg>

                                                <div 
                                                    class="flex flex-col items-end flex-1 text-right mx-3"
                                                    x-show="$store.sidebar.isOpen"
                                                    x-transition:enter="lg:transition lg:delay-100"
                                                    x-transition:enter-start="opacity-0"
                                                    x-transition:enter-end="opacity-100"
                                                >
                                                    <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                                        ' . Auth::user()->name . '
                                                    </span>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                        ' . Auth::user()->email . '
                                                    </span>
                                                </div>

                                                <div 
                                                    class="relative w-10 h-10 flex-shrink-0"
                                                    x-show="$store.sidebar.isOpen"
                                                    x-transition:enter="lg:transition lg:delay-100"
                                                    x-transition:enter-start="opacity-0"
                                                    x-transition:enter-end="opacity-100"
                                                >
                                                    <img src="' . img_chk_exist(Auth::user()->img) . '"
                                                        alt="user image"
                                                        class="w-10 h-10 rounded-full object-cover border border-gray-300 dark:border-gray-600 bg-gray-200">
                                                </div>
                                            </button>
                                        </form>
                                    </div>

                        ');
                }
            )

            /************************************* */




            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearch(true)
            ->discoverResources(base_path('Modules/Parent/Filament/Resources'), 'Modules\\Parent\\Filament\\Resources')
            ->discoverPages(base_path('Modules/Parent/Filament/Pages'), 'Modules\\Parent\\Filament\\Pages')
            ->discoverClusters(base_path('Modules/Parent/Filament/Clusters'), 'Modules\\Parent\\Filament\\Clusters')

            ->pages([
                Pages\Dashboard::class,
                StudentStats::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Parent/Filament/Widgets'), for: 'Modules\\Parent\\Filament\\Widgets')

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
            ->authMiddleware([
                Authenticate::class,
            ])
            ->navigationItems([
                NavigationItem::make()
                    ->label(fn() => __('ms_lang.private_teacher'))
                    ->url(fn() => route('find-teacher'))
                    ->icon('heroicon-o-pencil')
                    ->group(__('ms_lang.classes_management'))
            ])

            ->darkMode(false)
            ->brandLogo(asset('uploads/logo.png'))
            ->brandName(env('APP_NAME', ''))
            ->brandLogoHeight('')
            ->sidebarWidth('18rem')
            ->viteTheme('resources/css/app.css');
    }
}
