<?php

declare(strict_types=1);

namespace Narsil\Base\Definitions;

#region USE

use Narsil\Base\Enums\ModelOperationEnum;
use Narsil\Base\Implementations\Forms\AiPromptForm;
use Narsil\Base\Implementations\Requests\AiPromptFormRequest;
use Narsil\Base\Implementations\Tables\AiPromptTable;
use Narsil\Base\Models\AiPrompt;

#endregion

final class AiPromptDefinition extends AbstractModelDefinition
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function form(): ?string
    {
        return AiPromptForm::class;
    }

    /**
     * {@inheritDoc}
     */
    public function model(): string
    {
        return AiPrompt::class;
    }

    /**
     * {@inheritDoc}
     */
    public function operations(): array
    {
        return [
            ModelOperationEnum::EDIT,
            ModelOperationEnum::INDEX,
            ModelOperationEnum::UPDATE,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function request(): ?string
    {
        return AiPromptFormRequest::class;
    }

    /**
     * {@inheritDoc}
     */
    public function route(): string
    {
        return 'ai-prompts';
    }

    /**
     * {@inheritDoc}
     */
    public function table(): ?string
    {
        return AiPromptTable::class;
    }

    #endregion
}
