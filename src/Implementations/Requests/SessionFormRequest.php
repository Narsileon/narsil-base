<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\SessionFormRequest as Contract;
use Narsil\Base\Http\Requests\SessionFormRequest as BaseSessionFormRequest;

#endregion

class SessionFormRequest extends BaseSessionFormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    #endregion
}
