<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Actions\Elements;

#region USE

use Illuminate\Support\Collection;
use Narsil\Base\Implementations\Action;
use Narsil\Base\Models\Forms\AbstractFormCondition;
use Narsil\Base\Models\Forms\AbstractFormElement;

#endregion

class SyncElementConditions extends Action
{
    #region PUBLIC METHODS

    /**
     * @param AbstractFormElement $element
     * @param array $conditions
     *
     * @return AbstractFormElement
     */
    public function run(AbstractFormElement $element, array $conditions): AbstractFormElement
    {
        $element->conditions()->delete();

        $conditions = Collection::make($conditions)
            ->map(function ($condition, $index)
            {
                $condition[AbstractFormCondition::POSITION] = $index;

                return $condition;
            })
            ->toArray();

        $element->conditions()->createMany($conditions);

        return $element;
    }

    #endregion
}
