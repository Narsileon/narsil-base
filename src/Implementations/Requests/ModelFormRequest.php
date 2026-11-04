<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Contracts\Requests\ModelFormRequest as Contract;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Services\ModelDefinitionService;

#endregion

class ModelFormRequest extends ModelRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        $definition = $this->getDefinition();

        $parameter = app(ModelDefinitionService::class)->parameter($definition);

        if ($this->route($parameter) !== null)
        {
            $authorized = Gate::allows(AbilityEnum::UPDATE, $this->getModel());
        }
        else
        {
            $authorized = Gate::allows(AbilityEnum::CREATE, $definition->model());
        }

        return $authorized;
    }

    #endregion
}
