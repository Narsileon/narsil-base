<?php

declare(strict_types=1);

namespace Narsil\Base\Contracts;

interface RelationInput
{
    #region PUBLIC METHODS

    /**
     * @param string $identifier
     *
     * @return mixed
     */
    public static function resolveReference(string $identifier): mixed;

    #endregion
}
