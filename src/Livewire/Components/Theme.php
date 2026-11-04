<?php

declare(strict_types=1);

namespace Narsil\Base\Livewire\Components;

#region USE

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Component;
use Narsil\Base\Enums\ThemeEnum;
use Narsil\Base\Models\User;
use Narsil\Base\Models\Users\UserConfiguration;
use Narsil\Base\Validation\FormRule;

#endregion

final class Theme extends Component
{
    #region PROPERTIES

    /**
     * The selected theme.
     *
     * @var string
     */
    public string $theme = ThemeEnum::SYSTEM->value;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function mount(): void
    {
        $this->theme = (string) Session::get(UserConfiguration::THEME, ThemeEnum::SYSTEM->value);
    }

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.dropdown-menu.theme-dropdown-submenu');
    }

    /**
     * @param string $theme
     *
     * @return void
     */
    public function setTheme(string $theme): void
    {
        $this->theme = $theme;

        $this->validate([
            'theme' => [
                FormRule::REQUIRED,
                Rule::enum(ThemeEnum::class),
            ],
        ]);

        $user = Auth::user();

        if ($user)
        {
            $configuration = UserConfiguration::query()->firstWhere([
                UserConfiguration::USER_ID => $user->{User::ID},
            ]);

            $configuration?->update([
                UserConfiguration::THEME => $theme,
            ]);
        }

        Session::put(UserConfiguration::THEME, $theme);

        $this->dispatch('theme-updated', theme: $theme);
    }

    #endregion
}
