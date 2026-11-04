<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Users\Configurations;

#region USE

use Illuminate\View\View;
use Narsil\Base\Contracts\Requests\UserConfigurationEditRequest;
use Narsil\Base\Http\Controllers\RenderController;
use Narsil\Base\Models\Users\UserConfiguration;
use Narsil\Base\Services\ModelService;

#endregion

class UserConfigurationEditController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param UserConfigurationEditRequest $request
     *
     * @return View
     */
    public function __invoke(UserConfigurationEditRequest $request): View
    {
        return $this->renderBlade('narsil::pages.users.settings');
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getDescription(): string
    {
        return ModelService::getModelLabel(UserConfiguration::TABLE);
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return ModelService::getModelLabel(UserConfiguration::TABLE);
    }

    #endregion
}
