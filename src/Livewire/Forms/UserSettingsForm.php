<?php

declare(strict_types=1);

namespace Narsil\Base\Livewire\Forms;

#region USE

use Livewire\Form;
use Narsil\Base\Enums\ColorEnum;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Base\Validation\FormRule;

#endregion

class UserSettingsForm extends Form
{
    #region PROPERTIES

    /**
     * @var string
     */
    public string $color = ColorEnum::GRAY->value;

    /**
     * @var string
     */
    public string $language = LocaleEnum::ENGLISH->value;

    /**
     * @var double
     */
    public float $radius = 0.25;

    #endregion

    #region PROTECTED METHODS

    /**
     * @return array
     */
    protected function rules(): array
    {
        return [
            UserConfiguration::COLOR => [
                FormRule::SOMETIMES,
                FormRule::STRING,
                FormRule::in(ColorEnum::values()),
            ],
            UserConfiguration::LANGUAGE => [
                FormRule::SOMETIMES,
                FormRule::STRING,
                FormRule::min(1),
            ],
            UserConfiguration::RADIUS => [
                FormRule::SOMETIMES,
                FormRule::NUMERIC,
                FormRule::min(0),
                FormRule::max(1),
            ],
        ];
    }

    #endregion
}
