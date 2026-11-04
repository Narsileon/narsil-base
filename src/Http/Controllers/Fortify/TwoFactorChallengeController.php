<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fortify;

#region USE

use Illuminate\Contracts\View\View;
use Narsil\Base\Contracts\Forms\Fortify\TwoFactorChallengeForm;
use Narsil\Base\Contracts\Requests\Fortify\TwoFactorChallengeRequest;
use Narsil\Base\Http\Controllers\RenderController;

#endregion

class TwoFactorChallengeController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param TwoFactorChallengeRequest $request
     *
     * @return View
     */
    public function __invoke(TwoFactorChallengeRequest $request): View
    {
        $form = $this->getForm();

        return view('narsil::pages.fortify.form', [
            'form' => $form,
            'title' => $this->getTitle(),
        ]);
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getDescription(): string
    {
        return trans('narsil::ui.two_factor');
    }

    /**
     * @return TwoFactorChallengeForm
     */
    protected function getForm(): TwoFactorChallengeForm
    {
        $form = app(TwoFactorChallengeForm::class);

        return $form;
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.two_factor');
    }

    #endregion
}
