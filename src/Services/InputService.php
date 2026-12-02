<?php

declare(strict_types=1);

namespace Narsil\Base\Services;

#region USE

use Narsil\Base\Narsil;

#endregion

abstract class InputService
{
    #region PUBLIC METHODS

    /**
     * @param string $type
     *
     * @return string
     */
    public static function getIcon(string $type): string
    {
        return app(Narsil::class)
            ->inputIcons()[$type] ?? 'fa-solid-circle-question';
    }

    #endregion
}
