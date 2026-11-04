<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Models;

#region USE

use Illuminate\Http\RedirectResponse;
use Narsil\Base\Contracts\Requests\ModelDestroyRequest;
use Narsil\Base\Enums\ModelEventEnum;
use Narsil\Base\Enums\ModelHookEventEnum;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Base\Services\ModelDefinitionService;
use Narsil\Base\Services\ModelHookService;
use Narsil\Base\Services\ModelService;

#endregion

final class ModelDestroyController extends ModelController
{
    #region PUBLIC METHODS

    /**
     * @param ModelDestroyRequest $request
     *
     * @return RedirectResponse
     */
    public function __invoke(ModelDestroyRequest $request): RedirectResponse
    {
        $definition = $this->getDefinition($request);
        $definitionService = app(ModelDefinitionService::class);
        $model = $definitionService->resolveModel(
            $definition,
            $request->route($definitionService->parameter($definition)),
        );

        app(ModelHookService::class)
            ->run($model, ModelHookEventEnum::BEFORE_DESTROY, new ModelHookContext(
                request: $request,
                model: $model,
            ));

        $model->delete();

        app(ModelHookService::class)
            ->run($model, ModelHookEventEnum::AFTER_DESTROY, new ModelHookContext(
                request: $request,
                model: $model,
                result: $model,
            ));

        return $this
            ->redirect(route($definition->route() . '.index'))
            ->with('success', ModelService::getSuccessMessage($model->getTable(), ModelEventEnum::DELETED));
    }

    #endregion
}
