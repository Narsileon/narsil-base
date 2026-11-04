<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fortify;

#region USE

use Illuminate\Contracts\View\View;
use Narsil\Base\Contracts\Forms\Fortify\ConfirmPasswordForm;
use Narsil\Base\Contracts\Requests\Fortify\ConfirmPasswordRequest;
use Narsil\Base\Http\Controllers\RenderController;

#endregion

class ConfirmPasswordController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param ConfirmPasswordRequest $request
     *
     * @return View
     */
    public function __invoke(ConfirmPasswordRequest $request): View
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
        return trans('narsil::ui.confirm_password');
    }

    /**
     * @return ConfirmPasswordForm
     */
    protected function getForm(): ConfirmPasswordForm
    {
        $form = app(ConfirmPasswordForm::class);

        return $form;
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.confirm_password');
    }

    #endregion
}
