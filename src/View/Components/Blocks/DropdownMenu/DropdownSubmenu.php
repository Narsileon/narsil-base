<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\DropdownMenu;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class DropdownSubmenu extends Component
{
    #region CONSTRUCTOR

    /**
     * @param string $label
     * @param string|null $icon
     *
     * @return void
     */
    public function __construct(
        string $label,
        ?string $icon = null,
    ) {
        $this->icon = $icon;
        $this->label = $label;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string|null
     */
    public readonly ?string $icon;

    /**
     * @var string
     */
    public readonly string $label;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.dropdown-menu.dropdown-submenu');
    }

    #endregion
}
