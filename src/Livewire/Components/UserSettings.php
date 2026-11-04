<?php

declare(strict_types=1);

namespace Narsil\Base\Livewire\Components;

#region USE

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Livewire\Component;
use Narsil\Base\Contracts\Forms\Fortify\ProfileForm;
use Narsil\Base\Contracts\Forms\Fortify\TwoFactorForm;
use Narsil\Base\Contracts\Forms\Fortify\UpdatePasswordForm;
use Narsil\Base\Contracts\Forms\UserConfigurationForm;
use Narsil\Base\Enums\ColorEnum;
use Narsil\Base\Livewire\Forms\UserSettingsForm;
use Narsil\Base\Models\Setting;
use Narsil\Base\Models\User;
use Narsil\Base\Models\Users\UserConfiguration;

#endregion

final class UserSettings extends Component
{
    #region PROPERTIES

    /**
     * Whether the current user is authenticated.
     *
     * @var boolean
     */
    public bool $authenticated = false;

    /**
     * Whether the settings dialog should be opened when mounted.
     *
     * @var boolean
     */
    public bool $initiallyOpen = false;

    /**
     * The current user profile values.
     *
     * @var array<string,mixed>
     */
    public array $profileValues = [];

    /**
     * Whether two-factor authentication setup is waiting for confirmation.
     *
     * @var boolean
     */
    public bool $twoFactorPending = false;

    /**
     * Whether two-factor setup was started during the current modal session.
     *
     * @var boolean
     */
    public bool $twoFactorSetupStarted = false;

    /**
     * Whether two-factor authentication is confirmed for the current user.
     *
     * @var boolean
     */
    public bool $twoFactorEnabled = false;

    /**
     * The dynamic user configuration form.
     *
     * @var array<string,mixed>
     */
    public array $form = [];

    /**
     * @var UserSettingsForm
     */
    public UserSettingsForm $settings;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function disableTwoFactor(): void
    {
        $user = Auth::user();

        if ($user)
        {
            app(DisableTwoFactorAuthentication::class)($user);
        }

        $this->twoFactorEnabled = false;
        $this->twoFactorPending = false;
        $this->twoFactorSetupStarted = false;
    }

    /**
     * @return void
     */
    public function enableTwoFactor(): void
    {
        $user = Auth::user();

        if ($user)
        {
            app(EnableTwoFactorAuthentication::class)($user);
        }

        $this->twoFactorEnabled = false;
        $this->twoFactorPending = true;
        $this->twoFactorSetupStarted = true;
    }

    /**
     * @return object
     */
    public function getPasswordForm(): object
    {
        return json_decode(json_encode(app(UpdatePasswordForm::class)), false, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @return object
     */
    public function getProfileForm(): object
    {
        return json_decode(json_encode(app(ProfileForm::class)), false, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @return object
     */
    public function getTwoFactorForm(): object
    {
        return json_decode(json_encode(app(TwoFactorForm::class)), false, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @param boolean $initiallyOpen
     *
     * @return void
     */
    public function mount(bool $initiallyOpen = false): void
    {
        $form = app(UserConfigurationForm::class);

        $this->initiallyOpen = $initiallyOpen;

        $user = Auth::user();

        $this->authenticated = (bool) $user;
        $this->profileValues = [
            'avatar' => $user?->avatar,
            'first_name' => $user?->first_name,
            'last_name' => $user?->last_name,
        ];
        $this->twoFactorEnabled = (bool) $user?->two_factor_confirmed_at;
        $this->twoFactorPending = (bool) $user?->two_factor_secret;

        $settings = Schema::hasTable(Setting::TABLE);

        $this->settings->color = (string) Session::get(
            UserConfiguration::COLOR,
            $settings
                ? Setting::getValue(Setting::DEFAULT_COLOR, ColorEnum::GRAY->value)
                : ColorEnum::GRAY->value,
        );
        $this->form = json_decode(json_encode($form), true);

        $this->settings->language = (string) (Session::get(UserConfiguration::LANGUAGE) ?? app()->getLocale());

        $this->settings->radius = (float) Session::get(
            UserConfiguration::RADIUS,
            $settings
                ? (float) Setting::getValue(Setting::DEFAULT_RADIUS, 0.25)
                : 0.25,
        );
    }

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::livewire.user-settings');
    }

    /**
     * @return void
     */
    public function save(): void
    {
        $validated = $this->settings->validate();

        $user = Auth::user();

        if ($user)
        {
            $configuration = UserConfiguration::query()->firstWhere([
                UserConfiguration::USER_ID => $user->{User::ID},
            ]);

            $configuration?->update($validated);
        }

        Session::put(UserConfiguration::COLOR, $validated[UserConfiguration::COLOR]);
        Session::put(UserConfiguration::LANGUAGE, $validated[UserConfiguration::LANGUAGE]);
        Session::put(UserConfiguration::RADIUS, $validated[UserConfiguration::RADIUS]);

        app()->setLocale($validated[UserConfiguration::LANGUAGE]);

        Session::flash('narsil_user_settings_open', true);
        Session::save();

        $this->redirect(
            request()->header('Referer') ?: url()->previous(),
            navigate: false
        );
    }

    #endregion
}
