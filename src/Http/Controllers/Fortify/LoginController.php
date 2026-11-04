<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fortify;

#region USE

use Illuminate\Contracts\View\View;
use Narsil\Base\Contracts\Forms\Fortify\LoginForm;
use Narsil\Base\Contracts\Requests\Fortify\LoginRequest;
use Narsil\Base\Http\Controllers\RenderController;

#endregion

class LoginController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param LoginRequest $request
     *
     * @return View
     */
    public function __invoke(LoginRequest $request): View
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
        return trans('narsil::ui.connection');
    }

    /**
     * @return LoginForm
     */
    protected function getForm(): LoginForm
    {
        $form = app(LoginForm::class);

        return $form;
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.connection');
    }

    #endregion
}
