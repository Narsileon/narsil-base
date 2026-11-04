<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class DynamicForm extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $form
     * @param mixed $values
     * @param string $modelPrefix
     *
     * @return void
     */
    public function __construct(
        mixed $form,
        mixed $values = [],
        string $modelPrefix = ''
    ) {
        $this->form = $form;
        $this->modelPrefix = $modelPrefix;
        $this->values = $values;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $form;

    /**
     * @var string
     */
    public readonly string $modelPrefix;

    /**
     * @var mixed
     */
    public readonly mixed $values;

    #endregion

    #region PUBLIC METHODS

    /**
     * @param string $id
     *
     * @return string
     */
    public function modelName(string $id): string
    {
        return $this->modelPrefix . $id;
    }

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.dynamic-form');
    }

    #endregion
}
