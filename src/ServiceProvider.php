<?php

declare(strict_types=1);

namespace Narsil\Base;

#region USE

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Narsil\Base\Contracts\Actions\Mcp\GenerateImageMetadata;
use Narsil\Base\Contracts\Actions\Roles\ReplicateRole;
use Narsil\Base\Contracts\Actions\Roles\SyncRolePermissions;
use Narsil\Base\Contracts\Actions\Users\SyncUserPermissions;
use Narsil\Base\Contracts\Actions\Users\SyncUserRoles;
use Narsil\Base\Contracts\Forms\AiPromptForm;
use Narsil\Base\Contracts\Forms\AiProviderForm;
use Narsil\Base\Contracts\Forms\AssetForm;
use Narsil\Base\Contracts\Forms\Fortify\ConfirmPasswordForm;
use Narsil\Base\Contracts\Forms\Fortify\ForgotPasswordForm;
use Narsil\Base\Contracts\Forms\Fortify\LoginForm;
use Narsil\Base\Contracts\Forms\Fortify\ProfileForm;
use Narsil\Base\Contracts\Forms\Fortify\RegisterForm;
use Narsil\Base\Contracts\Forms\Fortify\ResetPasswordForm;
use Narsil\Base\Contracts\Forms\Fortify\TwoFactorChallengeForm;
use Narsil\Base\Contracts\Forms\Fortify\TwoFactorForm;
use Narsil\Base\Contracts\Forms\Fortify\UpdatePasswordForm;
use Narsil\Base\Contracts\Forms\PermissionForm;
use Narsil\Base\Contracts\Forms\RoleForm;
use Narsil\Base\Contracts\Forms\SettingsForm;
use Narsil\Base\Contracts\Forms\TanStackTableForm;
use Narsil\Base\Contracts\Forms\UserBookmarkForm;
use Narsil\Base\Contracts\Forms\UserConfigurationForm;
use Narsil\Base\Contracts\Forms\UserForm;
use Narsil\Base\Contracts\Menus\AuthMenu;
use Narsil\Base\Contracts\Menus\GuestMenu;
use Narsil\Base\Contracts\Menus\Home;
use Narsil\Base\Contracts\Menus\HomeSidebar;
use Narsil\Base\Contracts\Requests\AiPromptFormRequest;
use Narsil\Base\Contracts\Requests\AiProviderFormRequest;
use Narsil\Base\Contracts\Requests\AssetFormRequest;
use Narsil\Base\Contracts\Requests\FetchFormRequest;
use Narsil\Base\Contracts\Requests\Fortify\ConfirmPasswordRequest;
use Narsil\Base\Contracts\Requests\Fortify\CreateNewUserFormRequest;
use Narsil\Base\Contracts\Requests\Fortify\ForgotPasswordRequest;
use Narsil\Base\Contracts\Requests\Fortify\LoginRequest;
use Narsil\Base\Contracts\Requests\Fortify\RegisterRequest;
use Narsil\Base\Contracts\Requests\Fortify\ResetPasswordRequest;
use Narsil\Base\Contracts\Requests\Fortify\ResetUserPasswordFormRequest;
use Narsil\Base\Contracts\Requests\Fortify\TwoFactorChallengeRequest;
use Narsil\Base\Contracts\Requests\Fortify\UpdateUserPasswordFormRequest;
use Narsil\Base\Contracts\Requests\Fortify\UpdateUserProfileInformationFormRequest;
use Narsil\Base\Contracts\Requests\Fortify\VerifyEmailRequest;
use Narsil\Base\Contracts\Requests\HomeRequest;
use Narsil\Base\Contracts\Requests\ModelCreateRequest;
use Narsil\Base\Contracts\Requests\ModelDestroyManyRequest;
use Narsil\Base\Contracts\Requests\ModelDestroyRequest;
use Narsil\Base\Contracts\Requests\ModelEditRequest;
use Narsil\Base\Contracts\Requests\ModelFormRequest;
use Narsil\Base\Contracts\Requests\ModelIndexRequest;
use Narsil\Base\Contracts\Requests\ModelReplicateManyRequest;
use Narsil\Base\Contracts\Requests\ModelReplicateRequest;
use Narsil\Base\Contracts\Requests\PermissionFormRequest;
use Narsil\Base\Contracts\Requests\RoleFormRequest;
use Narsil\Base\Contracts\Requests\SessionFormRequest;
use Narsil\Base\Contracts\Requests\SettingsEditRequest;
use Narsil\Base\Contracts\Requests\SettingsFormRequest;
use Narsil\Base\Contracts\Requests\TanStackTableDestroyRequest;
use Narsil\Base\Contracts\Requests\TanStackTableFormRequest;
use Narsil\Base\Contracts\Requests\UserBookmarkDestroyRequest;
use Narsil\Base\Contracts\Requests\UserBookmarkFormRequest;
use Narsil\Base\Contracts\Requests\UserBookmarkIndexRequest;
use Narsil\Base\Contracts\Requests\UserConfigurationEditRequest;
use Narsil\Base\Contracts\Requests\UserConfigurationFormRequest;
use Narsil\Base\Contracts\Requests\UserFormRequest;
use Narsil\Base\Contracts\Resources\UserResource;
use Narsil\Base\Definitions\AiPromptDefinition;
use Narsil\Base\Definitions\AiProviderDefinition;
use Narsil\Base\Definitions\AssetDefinition;
use Narsil\Base\Definitions\PermissionDefinition;
use Narsil\Base\Definitions\RoleDefinition;
use Narsil\Base\Definitions\SettingDefinition;
use Narsil\Base\Definitions\UserDefinition;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Base\Http\Data\Forms\Inputs\AssetInputData;
use Narsil\Base\Http\Data\Forms\Inputs\CheckboxInputData;
use Narsil\Base\Http\Data\Forms\Inputs\DateInputData;
use Narsil\Base\Http\Data\Forms\Inputs\DatetimeInputData;
use Narsil\Base\Http\Data\Forms\Inputs\EmailInputData;
use Narsil\Base\Http\Data\Forms\Inputs\FileInputData;
use Narsil\Base\Http\Data\Forms\Inputs\IconInputData;
use Narsil\Base\Http\Data\Forms\Inputs\NumberInputData;
use Narsil\Base\Http\Data\Forms\Inputs\PasswordInputData;
use Narsil\Base\Http\Data\Forms\Inputs\RangeInputData;
use Narsil\Base\Http\Data\Forms\Inputs\RichTextInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SelectInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SwitchInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TableInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextareaInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TimeInputData;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Models\AiProvider;
use Narsil\Base\Models\Policies\Permission;
use Narsil\Base\Models\Policies\Role;
use Narsil\Base\Models\Setting;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Models\User;
use Narsil\Base\Providers\ActionServiceProvider;
use Narsil\Base\Providers\CommandServiceProvider;
use Narsil\Base\Providers\ConfigServiceProvider;
use Narsil\Base\Providers\FormRequestServiceProvider;
use Narsil\Base\Providers\FormServiceProvider;
use Narsil\Base\Providers\FortifyServiceProvider;
use Narsil\Base\Providers\HorizonServiceProvider;
use Narsil\Base\Providers\MenuServiceProvider;
use Narsil\Base\Providers\MiddlewareServiceProvider;
use Narsil\Base\Providers\MigrationServiceProvider;
use Narsil\Base\Providers\MorphServiceProvider;
use Narsil\Base\Providers\PluginServiceProvider;
use Narsil\Base\Providers\ResourceServiceProvider;
use Narsil\Base\Providers\RouteServiceProvider;
use Narsil\Base\Providers\TranslationServiceProvider;
use Narsil\Base\Providers\ViewServiceProvider;
use Narsil\Base\Services\ModelEventService;
use Narsil\Base\Services\TableRegistry;

#endregion

class ServiceProvider extends BaseServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        Model::preventLazyLoading(!App::isProduction());

        app(ModelEventService::class)->register();
    }

    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $this->app->singleton(Narsil::class, function ()
        {
            return new Narsil();
        });

        $this->app->singleton(TableRegistry::class);

        $this->app->register(CommandServiceProvider::class);
        $this->app->register(ConfigServiceProvider::class);
        $this->registerDefaults();
        $this->app->register(MigrationServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(TranslationServiceProvider::class);
        $this->app->register(ViewServiceProvider::class);

        $this->app->booting(function ()
        {
            $this->app->register(PluginServiceProvider::class);
            $this->registerProviders();
        });
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return void
     */
    protected function registerDefaults(): void
    {
        $narsil = $this->app->make(Narsil::class);

        $narsil
            ->action(GenerateImageMetadata::class, Implementations\Actions\Mcp\GenerateImageMetadata::class)
            ->action(ReplicateRole::class, Implementations\Actions\Roles\ReplicateRole::class)
            ->action(SyncRolePermissions::class, Implementations\Actions\Roles\SyncRolePermissions::class)
            ->action(SyncUserPermissions::class, Implementations\Actions\Users\SyncUserPermissions::class)
            ->action(SyncUserRoles::class, Implementations\Actions\Users\SyncUserRoles::class)
            ->field(AssetInputData::TYPE, AssetInputData::class, icon: 'fa-regular-file-lines')
            ->field(CheckboxInputData::TYPE, CheckboxInputData::class, icon: 'fa-regular-square-check')
            ->field(DateInputData::TYPE, DateInputData::class, icon: 'fa-regular-calendar')
            ->field(DatetimeInputData::TYPE, DatetimeInputData::class, icon: 'fa-regular-calendar')
            ->field(EmailInputData::TYPE, EmailInputData::class, icon: 'fa-regular-envelope')
            ->field(FileInputData::TYPE, FileInputData::class, icon: 'fa-regular-file-lines')
            ->field(IconInputData::TYPE, IconInputData::class, icon: 'fa-solid-palette')
            ->field(NumberInputData::TYPE, NumberInputData::class, icon: 'fa-solid-hashtag')
            ->field(PasswordInputData::TYPE, PasswordInputData::class, icon: 'fa-solid-key')
            ->field(RangeInputData::TYPE, RangeInputData::class, icon: 'fa-solid-sliders')
            ->field(RichTextInputData::TYPE, RichTextInputData::class, icon: 'fa-solid-spell-check')
            ->field(SelectInputData::TYPE, SelectInputData::class, icon: 'fa-solid-list')
            ->field(SwitchInputData::TYPE, SwitchInputData::class, icon: 'fa-solid-toggle-on')
            ->field(TableInputData::TYPE, TableInputData::class, icon: 'fa-solid-table-columns')
            ->field(TextareaInputData::TYPE, TextareaInputData::class, icon: 'fa-solid-font')
            ->field(TextInputData::TYPE, TextInputData::class, icon: 'fa-solid-font')
            ->field(TimeInputData::TYPE, TimeInputData::class, icon: 'fa-regular-clock')
            ->form(AiPromptForm::class, Implementations\Forms\AiPromptForm::class)
            ->form(AiProviderForm::class, Implementations\Forms\AiProviderForm::class)
            ->form(AssetForm::class, Implementations\Forms\AssetForm::class)
            ->form(ConfirmPasswordForm::class, Implementations\Forms\Fortify\ConfirmPasswordForm::class)
            ->form(ForgotPasswordForm::class, Implementations\Forms\Fortify\ForgotPasswordForm::class)
            ->form(LoginForm::class, Implementations\Forms\Fortify\LoginForm::class)
            ->form(PermissionForm::class, Implementations\Forms\PermissionForm::class)
            ->form(ProfileForm::class, Implementations\Forms\Fortify\ProfileForm::class)
            ->form(RegisterForm::class, Implementations\Forms\Fortify\RegisterForm::class)
            ->form(ResetPasswordForm::class, Implementations\Forms\Fortify\ResetPasswordForm::class)
            ->form(RoleForm::class, Implementations\Forms\RoleForm::class)
            ->form(SettingsForm::class, Implementations\Forms\SettingsForm::class)
            ->form(TanStackTableForm::class, Implementations\Forms\TanStackTableForm::class)
            ->form(TwoFactorChallengeForm::class, Implementations\Forms\Fortify\TwoFactorChallengeForm::class)
            ->form(TwoFactorForm::class, Implementations\Forms\Fortify\TwoFactorForm::class)
            ->form(UpdatePasswordForm::class, Implementations\Forms\Fortify\UpdatePasswordForm::class)
            ->form(UserBookmarkForm::class, Implementations\Forms\UserBookmarkForm::class)
            ->form(UserConfigurationForm::class, Implementations\Forms\UserConfigurationForm::class)
            ->form(UserForm::class, Implementations\Forms\UserForm::class)
            ->locales(LocaleEnum::values())
            ->menu(AuthMenu::class, Implementations\Menus\AuthMenu::class)
            ->menu(GuestMenu::class, Implementations\Menus\GuestMenu::class)
            ->menu(Home::class, Implementations\Menus\Home::class)
            ->menu(HomeSidebar::class, Implementations\Menus\HomeSidebar::class)
            ->modelDefinition(AiPrompt::class, AiPromptDefinition::class)
            ->modelDefinition(AiProvider::class, AiProviderDefinition::class)
            ->modelDefinition(Asset::class, AssetDefinition::class)
            ->modelDefinition(Permission::class, PermissionDefinition::class)
            ->modelDefinition(Role::class, RoleDefinition::class)
            ->modelDefinition(Setting::class, SettingDefinition::class)
            ->modelDefinition(User::class, UserDefinition::class)
            ->relation(AssetInputData::TYPE)
            ->request(AiPromptFormRequest::class, Implementations\Requests\AiPromptFormRequest::class)
            ->request(AiProviderFormRequest::class, Implementations\Requests\AiProviderFormRequest::class)
            ->request(AssetFormRequest::class, Implementations\Requests\AssetFormRequest::class)
            ->request(ConfirmPasswordRequest::class, Implementations\Requests\Fortify\ConfirmPasswordRequest::class)
            ->request(CreateNewUserFormRequest::class, Implementations\Requests\Fortify\CreateNewUserFormRequest::class)
            ->request(FetchFormRequest::class, Implementations\Requests\FetchFormRequest::class)
            ->request(ForgotPasswordRequest::class, Implementations\Requests\Fortify\ForgotPasswordRequest::class)
            ->request(HomeRequest::class, Implementations\Requests\HomeRequest::class)
            ->request(LoginRequest::class, Implementations\Requests\Fortify\LoginRequest::class)
            ->request(ModelCreateRequest::class, Implementations\Requests\ModelCreateRequest::class)
            ->request(ModelDestroyManyRequest::class, Implementations\Requests\ModelDestroyManyRequest::class)
            ->request(ModelDestroyRequest::class, Implementations\Requests\ModelDestroyRequest::class)
            ->request(ModelEditRequest::class, Implementations\Requests\ModelEditRequest::class)
            ->request(ModelFormRequest::class, Implementations\Requests\ModelFormRequest::class)
            ->request(ModelIndexRequest::class, Implementations\Requests\ModelIndexRequest::class)
            ->request(ModelReplicateManyRequest::class, Implementations\Requests\ModelReplicateManyRequest::class)
            ->request(ModelReplicateRequest::class, Implementations\Requests\ModelReplicateRequest::class)
            ->request(PermissionFormRequest::class, Implementations\Requests\PermissionFormRequest::class)
            ->request(RegisterRequest::class, Implementations\Requests\Fortify\RegisterRequest::class)
            ->request(ResetPasswordRequest::class, Implementations\Requests\Fortify\ResetPasswordRequest::class)
            ->request(ResetUserPasswordFormRequest::class, Implementations\Requests\Fortify\ResetUserPasswordFormRequest::class)
            ->request(RoleFormRequest::class, Implementations\Requests\RoleFormRequest::class)
            ->request(SessionFormRequest::class, Implementations\Requests\SessionFormRequest::class)
            ->request(SettingsEditRequest::class, Implementations\Requests\SettingsEditRequest::class)
            ->request(SettingsFormRequest::class, Implementations\Requests\SettingsFormRequest::class)
            ->request(TanStackTableDestroyRequest::class, Implementations\Requests\TanStackTableDestroyRequest::class)
            ->request(TanStackTableFormRequest::class, Implementations\Requests\TanStackTableFormRequest::class)
            ->request(TwoFactorChallengeRequest::class, Implementations\Requests\Fortify\TwoFactorChallengeRequest::class)
            ->request(UpdateUserPasswordFormRequest::class, Implementations\Requests\Fortify\UpdateUserPasswordFormRequest::class)
            ->request(UpdateUserProfileInformationFormRequest::class, Implementations\Requests\Fortify\UpdateUserProfileInformationFormRequest::class)
            ->request(UserBookmarkDestroyRequest::class, Implementations\Requests\UserBookmarkDestroyRequest::class)
            ->request(UserBookmarkFormRequest::class, Implementations\Requests\UserBookmarkFormRequest::class)
            ->request(UserBookmarkIndexRequest::class, Implementations\Requests\UserBookmarkIndexRequest::class)
            ->request(UserConfigurationEditRequest::class, Implementations\Requests\UserConfigurationEditRequest::class)
            ->request(UserConfigurationFormRequest::class, Implementations\Requests\UserConfigurationFormRequest::class)
            ->request(UserFormRequest::class, Implementations\Requests\UserFormRequest::class)
            ->request(VerifyEmailRequest::class, Implementations\Requests\Fortify\VerifyEmailRequest::class)
            ->resource(UserResource::class, Implementations\Resources\UserResource::class);
    }

    /**
     * @return void
     */
    protected function registerProviders(): void
    {
        $this->app->register(ActionServiceProvider::class);
        $this->app->register(FormRequestServiceProvider::class);
        $this->app->register(FormServiceProvider::class);
        $this->app->register(FortifyServiceProvider::class);
        $this->app->register(HorizonServiceProvider::class);
        $this->app->register(MenuServiceProvider::class);
        $this->app->register(MiddlewareServiceProvider::class);
        $this->app->register(MorphServiceProvider::class);
        $this->app->register(ResourceServiceProvider::class);
    }

    #endregion
}
