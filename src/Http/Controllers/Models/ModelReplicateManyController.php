<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Models;

#region USE

use Illuminate\Http\RedirectResponse;
use Narsil\Base\Contracts\Requests\ModelReplicateManyRequest;
use Narsil\Base\Enums\ModelEventEnum;
use Narsil\Base\Enums\ModelHookEventEnum;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Base\Services\ModelDefinitionService;
use Narsil\Base\Services\ModelHookService;
use Narsil\Base\Services\ModelService;

#endregion

final class ModelReplicateManyController extends ModelController
{
    #region PUBLIC METHODS

    /**
     * @param ModelReplicateManyRequest $request
     *
     * @return RedirectResponse
     */
    public function __invoke(ModelReplicateManyRequest $request): RedirectResponse
    {
        $definition = $this->getDefinition($request);
        $modelClass = $definition->model();
        $definitionService = app(ModelDefinitionService::class);
        $model = new $modelClass();

        $models = $modelClass::query()
            ->findMany($request->validated(ModelReplicateManyRequest::IDS));

        foreach ($models as $model)
        {
            app(ModelHookService::class)
                ->run($model, ModelHookEventEnum::BEFORE_REPLICATE, new ModelHookContext(
                    request: $request,
                    model: $model,
                ));

            $replicated = app($definition->replicateAction())
                ->run($model);

            app(ModelHookService::class)
                ->run($replicated, ModelHookEventEnum::AFTER_REPLICATE, new ModelHookContext(
                    request: $request,
                    model: $replicated,
                    result: $replicated,
                ));
        }

        return back()
            ->with('success', ModelService::getSuccessMessage($model->getTable(), ModelEventEnum::REPLICATED_MANY));
    }

    #endregion
}
