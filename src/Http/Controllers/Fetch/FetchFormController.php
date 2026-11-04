<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Fetch;

#region USE

use Illuminate\Http\JsonResponse;
use Narsil\Base\Contracts\Requests\FetchFormRequest;

#endregion

class FetchFormController
{
    #region PUBLIC METHODS

    /**
     * @param FetchFormRequest $request
     * @param string $form
     *
     * @return JsonResponse
     */
    public function __invoke(FetchFormRequest $request, string $form): JsonResponse
    {
        $form = app($form);

        return response()->json($form);
    }

    #endregion
}
