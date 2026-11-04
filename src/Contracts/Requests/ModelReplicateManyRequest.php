<?php

declare(strict_types=1);

namespace Narsil\Base\Contracts\Requests;

#region USE

use Narsil\Base\Contracts\FormRequest;

#endregion

interface ModelReplicateManyRequest extends FormRequest
{
    #region CONSTANTS

    /**
     * @var string
     */
    public const IDS = 'ids';

    #endregion
}
