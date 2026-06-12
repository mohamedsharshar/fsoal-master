<?php

namespace Modules\Teacher\Filament\Pages;

use Filament\Pages\Page;


class AccountSetting extends Page
{

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'teacher::filament.pages.account_settings';

protected static bool $shouldRegisterNavigation = false;
    public static function getNavigationLabel(): string
    {
        return __('ms_lang.account_settings');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }
    //----------------------------------------------------------------------
    public static function getBreadCrumb(): string
    {
        return __('ms_lang.account_settings');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.account_settings');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.account_settings');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.account_settings');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.account_settings');
    }

    protected static ?int $navigationSort = 4;
}
