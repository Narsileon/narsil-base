<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Contracts\Requests\ModelDestroyManyRequest as Contract;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Validation\FormRule;

#endregion

class ModelDestroyManyRequest extends ModelRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return Gate::allows(AbilityEnum::DELETE_ANY, $this->getDefinition()->model());
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            self::IDS => [
                FormRule::LIST,
            ],
        ];
    }

    #endregion
}
