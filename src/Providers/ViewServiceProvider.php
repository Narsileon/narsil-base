<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Narsil\Base\Contracts\Menus\AuthMenu;
use Narsil\Base\Contracts\Menus\GuestMenu;
use Narsil\Base\Contracts\Menus\Home;
use Narsil\Base\Contracts\Menus\HomeSidebar;
use Narsil\Base\Enums\ColorEnum;
use Narsil\Base\Livewire\Components\InputRelations;
use Narsil\Base\Livewire\Components\Theme;
use Narsil\Base\Livewire\Components\UserSettings;
use Narsil\Base\Models\Setting;
use Narsil\Base\Models\Users\UserConfiguration;
use Narsil\Base\Narsil;
use Narsil\Base\Services\LocaleService;

#endregion

final class ViewServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        Livewire::component('narsil-input-relations', InputRelations::class);
        Livewire::component('narsil-theme', Theme::class);
        Livewire::component('narsil-user-settings', UserSettings::class);

        $this->loadViewsFrom([
            __DIR__ . '/../../resources/views',
        ], 'narsil');

        Blade::componentNamespace('Narsil\\Base\\View\\Components', 'narsil');

        View::composer('narsil::layouts.auth', function ($view): void
        {
            $home = app(Home::class)->jsonSerialize();
            $settings = Schema::hasTable(Setting::TABLE)
                ? Setting::getValues()
                : [];
            $sidebars = [
                'base' => app(HomeSidebar::class)->jsonSerialize(),
            ];

            $view->with([
                'auth' => Auth::user(),
                'defaultColor' => $settings[Setting::DEFAULT_COLOR] ?? ColorEnum::GRAY->value,
                'defaultRadius' => (float) ($settings[Setting::DEFAULT_RADIUS] ?? 0.25),
                'menu' => app(Auth::check() ? AuthMenu::class : GuestMenu::class)->jsonSerialize(),
                'navigation' => [
                    'breadcrumb' => [],
                    'home' => $home,
                    'sidebars' => $sidebars,
                ],
                'session' => $this->getSession(),
                'sidebar' => $sidebars['base'],
                'sidebarName' => 'base',
            ]);
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return array<string,mixed>
     */
    private function getSession(): array
    {
        return [
            'languages' => LocaleService::languageOptions(app(Narsil::class)->getLocales()),
            'locale' => app()->getLocale(),

            UserConfiguration::COLOR => Session::get(UserConfiguration::COLOR),
            UserConfiguration::RADIUS => Session::get(UserConfiguration::RADIUS),
            UserConfiguration::THEME => Session::get(UserConfiguration::THEME),
        ];
    }

    #endregion
}
