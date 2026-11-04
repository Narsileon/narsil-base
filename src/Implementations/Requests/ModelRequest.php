<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Contracts\ModelDefinition;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Services\ModelDefinitionService;

#endregion

abstract class ModelRequest extends FormRequest
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [];
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return ModelDefinition
     */
    protected function getDefinition(): ModelDefinition
    {
        return app(ModelDefinitionService::class)->resolve($this->route('model'));
    }

    /**
     * @return Model
     */
    protected function getModel(): Model
    {
        $service = app(ModelDefinitionService::class);
        $definition = $this->getDefinition();
        $parameter = $service->parameter($definition);
        $model = $service->resolveModel($definition, $this->route($parameter));
        $this->route()->setParameter($parameter, $model);

        return $model;
    }

    #endregion
}
