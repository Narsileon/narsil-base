<?php

declare(strict_types=1);

namespace Narsil\Base\Mcp\Tools;

#region USE

use DomainException;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Gate;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;
use Narsil\Base\Contracts\Actions\Mcp\GenerateImageMetadata as GenerateImageMetadataAction;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Ai\MetadataGenerator;

#endregion

#[IsReadOnly]
final class GenerateImageMetadata extends Tool
{
    #region PROPERTIES

    /**
     * @var string
     */
    protected string $description = 'Suggest accessible alt text and a caption for a stored Narsil image in the requested language. Suggestions are returned without saving.';

    #endregion

    #region PUBLIC METHODS

    /**
     * @param Request $request
     * @param GenerateImageMetadataAction $action
     *
     * @return Response|ResponseFactory
     */
    public function handle(Request $request, GenerateImageMetadataAction $action): Response|ResponseFactory
    {
        $arguments = $request->validate([
            'asset_id' => ['required', 'uuid'],
            'language' => ['required', 'string', 'regex:/^[a-zA-Z]{2,3}(?:[-_][a-zA-Z0-9]{2,8})*$/', 'max:35'],
        ]);

        $asset = Asset::query()->find($arguments['asset_id']);

        if (!$asset || Gate::denies(AbilityEnum::UPDATE, $asset))
        {
            $response = Response::error('The asset is unavailable or you lack permission to edit it.');
        }
        else
        {
            try
            {
                $response = Response::structured($action->run($asset, $arguments['language']));
            }
            catch (DomainException $exception)
            {
                $response = Response::error($exception->getMessage());
            }
        }

        return $response;
    }

    /**
     * {@inheritDoc}
     */
    public function outputSchema(JsonSchema $schema): array
    {
        return MetadataGenerator::schema($schema, GenerateImageMetadataAction::FIELDS);
    }

    /**
     * {@inheritDoc}
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'asset_id' => $schema->string()->description('UUID of the image in Narsil.')->required(),
            'language' => $schema->string()->max(35)->description('Language tag for the suggestions, such as en or fr-CA.')->required(),
        ];
    }

    #endregion
}
