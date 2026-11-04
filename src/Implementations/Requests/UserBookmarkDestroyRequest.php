<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\UserBookmarkDestroyRequest as Contract;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\Users\UserBookmark;

#endregion

class UserBookmarkDestroyRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return $this->user() !== null
            && $this->route('userBookmark')->{UserBookmark::USER_ID} === $this->user()->getAuthIdentifier();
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
