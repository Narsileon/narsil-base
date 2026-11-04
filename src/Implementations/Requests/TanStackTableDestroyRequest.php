<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\TanStackTableDestroyRequest as Contract;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\Users\TanStackTable;

#endregion

class TanStackTableDestroyRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return $this->route('table')->{TanStackTable::USER_ID} === $this->user()->getAuthIdentifier();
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
