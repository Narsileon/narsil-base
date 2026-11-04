<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Contracts\Requests\ModelDestroyRequest as Contract;
use Narsil\Base\Enums\AbilityEnum;

#endregion

class ModelDestroyRequest extends ModelRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return Gate::allows(AbilityEnum::DELETE, $this->getModel());
    }

    #endregion
}
