<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Assets;

#region USE

use Illuminate\Http\JsonResponse;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Http\Requests\SearchRequest;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetOptionService;

#endregion

final class AssetSearchController
{
    #region PUBLIC METHODS

    /**
     * @param SearchRequest $request
     *
     * @return JsonResponse
     */
    public function __invoke(SearchRequest $request): JsonResponse
    {
        $search = $request->validated(SearchRequest::SEARCH);

        $selectOptions = Asset::query()
            ->when($search, function ($query) use ($search)
            {
                return $query
                    ->where(Asset::PATH, 'like', "%$search%");
            })
            ->orderBy(Asset::PATH)
            ->get()
            ->map(function (Asset $asset): OptionData
            {
                $option = new OptionData(
                    label: $asset->{Asset::ATTRIBUTE_FILENAME},
                    value: Asset::TABLE . '-' . $asset->getKey(),
                );

                $option->set('imageUrl', AssetOptionService::imageUrl($asset));
                $option->set('preview', AssetOptionService::previewUrl($asset));

                return $option;
            })
            ->all();

        return response()
            ->json($selectOptions);
    }

    #endregion
}
