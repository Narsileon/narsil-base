<?php

declare(strict_types=1);

namespace Narsil\Base\Services\Ai;

#region USE

use DomainException;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Ai\Ai;
use Laravel\Ai\Files\Image;
use Laravel\Ai\StructuredAnonymousAgent;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Models\AiProvider;
use Throwable;

#endregion

final class MetadataGenerator
{
    #region PUBLIC METHODS

    /**
     * @param JsonSchema $schema
     * @param array<string,int> $fields
     *
     * @return array<string,mixed>
     */
    public static function schema(JsonSchema $schema, array $fields): array
    {
        $properties = [];

        foreach ($fields as $field => $limit)
        {
            $properties[$field] = $schema->string()->max($limit)->required();
        }

        return $properties;
    }

    /**
     * @param string $type
     * @param string $language
     * @param array<string,int> $fields
     * @param string $source
     * @param Image[] $attachments
     *
     * @return array<string,string>
     */
    public function generate(string $type, string $language, array $fields, string $source = '', array $attachments = []): array
    {
        $settings = AiProvider::query()->where(AiProvider::IS_DEFAULT, true)->first();

        if (!$settings)
        {
            throw new DomainException('Set a default AI provider in Narsil before generating metadata.');
        }

        $template = AiPrompt::query()->where(AiPrompt::TYPE, $type)->first();

        if (!$template)
        {
            throw new DomainException('The AI prompt for this type is unavailable.');
        }

        $prompt = Str::replace(':language', $language, $template->{AiPrompt::PROMPT});
        $prompt .= "\n\nRequested output language: $language.";

        if ($source !== '')
        {
            $prompt .= "\n\nPage source:\n" . $source;
        }

        try
        {
            $provider = Ai::build([
                ...Ai::getInstanceConfig($settings->{AiProvider::PROVIDER}),
                'key' => $settings->{AiProvider::API_KEY},
                'name' => 'narsil_metadata',
            ]);

            $response = new StructuredAnonymousAgent(
                instructions: $template->{AiPrompt::INSTRUCTIONS},
                messages: [],
                schema: function (JsonSchema $schema) use ($fields): array
                {
                    return self::schema($schema, $fields);
                },
                tools: [],
            )->prompt(
                attachments: $attachments,
                model: $settings->{AiProvider::MODEL},
                prompt: $prompt,
                provider: $provider->name(),
                timeout: 45,
            )->toArray();
        }
        catch (Throwable)
        {
            throw new DomainException('Metadata generation failed. Check the default AI provider, credentials, and model capabilities.');
        }

        $metadata = [];
        $rules = [];

        foreach ($fields as $field => $limit)
        {
            $value = $response[$field] ?? null;
            $metadata[$field] = null;

            if (is_string($value))
            {
                $metadata[$field] = Str::trim($value);
            }

            $rules[$field] = ['required', 'string', "max:$limit"];
        }

        if (Validator::make($metadata, $rules)->fails())
        {
            throw new DomainException('The AI model returned invalid metadata. Try generating it again.');
        }

        return $metadata;
    }

    #endregion
}
