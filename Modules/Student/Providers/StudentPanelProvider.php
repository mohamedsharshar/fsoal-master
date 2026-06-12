<?php

namespace Modules\Student\Providers;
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
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Admin\Filament\Resources\RoleResource;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;


class StudentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // dd($panel);
        return $panel
            ->id('Student')
            ->path('student')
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

            ->discoverResources(base_path('Modules/Student/Filament/Resources'), 'Modules\\Student\\Filament\\Resources')
            ->discoverPages(base_path('Modules/Student/Filament/Pages'), 'Modules\\Student\\Filament\\Pages')
            ->discoverClusters(base_path('Modules/Student/Filament/Clusters'), 'Modules\\Student\\Filament\\Clusters')

            ->pages([
                // Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Student/Filament/Widgets'), for: 'Modules\\Student\\Filament\\Widgets')

            ->widgets([
                // Widgets\AccountWidget::class,
                // Widgets\FilamentInfoWidget::class,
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
                    ->label(fn() => __('ms_lang.find_teacher'))
                    ->url(fn() => route('find-teacher'))
                    ->group(fn() => __('ms_lang.my_classes'))
                    ->sort(2),

                NavigationItem::make()
                    ->label(fn() => __('ms_lang.find_class_package'))
                    ->group(fn() => __('ms_lang.my_classes'))
                    ->url(fn() => route('classes.index'))
                    ->sort(3),




            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label(fn() => __('ms_lang.my_classes'))
                    ->icon('heroicon-o-building-library'),


                NavigationGroup::make()
                    ->label(fn() => __('ms_lang.question_bank'))
                    ->icon('heroicon-o-document-text'),


                NavigationGroup::make()
                    ->label(fn() => __('ms_lang.account_settings'))
                    ->icon('heroicon-o-cog-6-tooth'),


                NavigationGroup::make()
                    ->label(fn() => __('ms_lang.other'))
                    ->icon('heroicon-o-ellipsis-horizontal'),


            ])
            ->darkMode(false)
            ->brandName(env('APP_NAME', ''))
            ->brandLogo(asset('uploads/logo.png'))
            ->brandLogoHeight('3rem')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
            ->viteTheme('resources/css/app.css');
    }
}
