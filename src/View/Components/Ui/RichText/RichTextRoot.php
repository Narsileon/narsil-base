<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Ui\RichText;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class RichTextRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param string|null $html
     *
     * @return void
     */
    public function __construct(
        ?string $html = null
    ) {
        $this->html = $html;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string|null
     */
    public readonly ?string $html;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.ui.rich-text.rich-text-root');
    }

    #endregion
}
