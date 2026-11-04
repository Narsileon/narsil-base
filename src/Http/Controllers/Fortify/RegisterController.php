<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fortify;

#region USE

use Illuminate\Contracts\View\View;
use Narsil\Base\Contracts\Forms\Fortify\RegisterForm;
use Narsil\Base\Contracts\Requests\Fortify\RegisterRequest;
use Narsil\Base\Http\Controllers\RenderController;

#endregion

class RegisterController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param RegisterRequest $request
     *
     * @return View
     */
    public function __invoke(RegisterRequest $request): View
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
        return trans('narsil::ui.registration');
    }

    /**
     * @return RegisterForm
     */
    protected function getForm(): RegisterForm
    {
        $form = app(RegisterForm::class);

        return $form;
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.registration');
    }

    #endregion
}
