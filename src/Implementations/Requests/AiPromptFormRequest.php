<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Contracts\Requests\AiPromptFormRequest as Contract;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Validation\FormRule;

#endregion

class AiPromptFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        $prompt = $this->route('aiPrompt');

        return $prompt instanceof AiPrompt && Gate::allows(AbilityEnum::UPDATE, $prompt);
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            AiPrompt::INSTRUCTIONS => [FormRule::REQUIRED, FormRule::STRING, FormRule::max(4000)],
            AiPrompt::PROMPT => [FormRule::REQUIRED, FormRule::STRING, FormRule::max(4000)],
        ];
    }

    #endregion
}
