<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Forms;

#region USE

use Narsil\Base\Enums\OperatorEnum;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\SelectInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TableInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Models\Forms\AbstractFormCondition;
use Narsil\Base\Models\Forms\AbstractFormElement;

#endregion

class ConditionForm extends Form
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        return [
            new FormStepData(
                id: 'condition',
                label: trans('narsil::validation.attributes.conditions'),
                elements: [
                    new FieldData(
                        id: AbstractFormElement::RELATION_CONDITIONS,
                        input: new TableInputData(
                            columns: [
                                new FieldData(
                                    id: AbstractFormCondition::HANDLE,
                                    required: true,
                                    input: new TextInputData(),
                                ),
                                new FieldData(
                                    id: AbstractFormCondition::OPERATOR,
                                    required: true,
                                    input: new SelectInputData(
                                        options: [
                                            OperatorEnum::option(OperatorEnum::EQUALS),
                                            OperatorEnum::option(OperatorEnum::NOT_EQUALS),
                                            OperatorEnum::option(OperatorEnum::GREATER_THAN),
                                            OperatorEnum::option(OperatorEnum::GREATER_THAN_OR_EQUAL),
                                            OperatorEnum::option(OperatorEnum::LESS_THAN),
                                            OperatorEnum::option(OperatorEnum::LESS_THAN_OR_EQUAL),
                                        ]
                                    ),
                                ),
                                new FieldData(
                                    id: AbstractFormCondition::VALUE,
                                    required: true,
                                    input: new TextInputData(),
                                ),
                            ],
                        ),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
