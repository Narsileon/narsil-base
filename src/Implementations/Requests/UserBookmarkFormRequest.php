<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\UserBookmarkFormRequest as Contract;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\Users\UserBookmark;
use Narsil\Base\Validation\FormRule;

#endregion

class UserBookmarkFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        $bookmark = $this->route('userBookmark');

        return $this->user() !== null
            && (!$bookmark || $bookmark->{UserBookmark::USER_ID} === $this->user()->getAuthIdentifier());
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            UserBookmark::NAME => [
                FormRule::STRING,
                FormRule::REQUIRED,
            ],
            UserBookmark::URL => [
                FormRule::STRING,
                FormRule::SOMETIMES,
            ],
        ];
    }

    #endregion
}
