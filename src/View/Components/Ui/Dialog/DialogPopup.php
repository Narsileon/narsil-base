<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Ui\Dialog;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class DialogPopup extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $showCloseButton
     * @param string $variant
     *
     * @return void
     */
    public function __construct(
        mixed $showCloseButton = true,
        string $variant = 'default',
    ) {
        $this->showCloseButton = $showCloseButton;
        $this->variant = $variant;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $showCloseButton;

    /**
     * @var string
     */
    public readonly string $variant;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.ui.dialog.dialog-popup');
    }

    #endregion
}
