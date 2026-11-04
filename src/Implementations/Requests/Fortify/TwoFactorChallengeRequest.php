<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests\Fortify;

#region USE

use Narsil\Base\Contracts\Requests\Fortify\TwoFactorChallengeRequest as Contract;
use Narsil\Base\Implementations\FormRequest;

#endregion

class TwoFactorChallengeRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [];
    }

    #endregion
}
