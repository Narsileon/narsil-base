<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Ui\DropdownMenu;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class DropdownMenuPositioner extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $align
     * @param int $offset
     *
     * @return void
     */
    public function __construct(
        mixed $align = 'start',
        int $offset = 4
    ) {
        $this->align = $align;
        $this->offset = $offset;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $align;

    /**
     * @var int
     */
    public readonly int $offset;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.ui.dropdown-menu.dropdown-menu-positioner');
    }

    #endregion
}
