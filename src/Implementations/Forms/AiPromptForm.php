<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Contracts\Forms\AiPromptForm as Contract;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\TextareaInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Services\RouteService;

#endregion

class AiPromptForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model);

        $this->routes(RouteService::getNames(AiPrompt::TABLE));
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        return [
            new FormStepData(
                elements: [
                    new FieldData(
                        id: AiPrompt::INSTRUCTIONS,
                        input: new TextareaInputData(),
                        required: true,
                    ),
                    new FieldData(
                        id: AiPrompt::PROMPT,
                        input: new TextareaInputData(),
                        required: true,
                    ),
                ],
            ),
        ];
    }

    #endregion
}
