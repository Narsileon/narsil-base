<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fortify;

#region USE

use Illuminate\Contracts\View\View;
use Narsil\Base\Contracts\Forms\Fortify\ForgotPasswordForm;
use Narsil\Base\Contracts\Requests\Fortify\ForgotPasswordRequest;
use Narsil\Base\Http\Controllers\RenderController;

#endregion

class ForgotPasswordController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param ForgotPasswordRequest $request
     *
     * @return View
     */
    public function __invoke(ForgotPasswordRequest $request): View
    {
        $form = $this->getForm();

        return view('narsil::pages.fortify.form', [
            'form' => $form,
            'status' => session('status'),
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
        return trans('narsil::ui.reset_password');
    }

    /**
     * @return ForgotPasswordForm
     */
    protected function getForm(): ForgotPasswordForm
    {
        $form = app(ForgotPasswordForm::class);

        return $form;
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.reset_password');
    }

    #endregion
}
