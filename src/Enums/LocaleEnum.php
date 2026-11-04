<?php

declare(strict_types=1);

namespace Narsil\Base\Enums;

#region USE

use Narsil\Base\Traits\Enumerable;

#endregion

enum LocaleEnum: string
{
    use Enumerable;

    #region CASES

    /**
     * @var string
     */
    case ENGLISH = 'en';
    /**
     * @var string
     */
    case GERMAN = 'de';
    /**
     * @var string
     */
    case FRENCH = 'fr';

    #endregion
}
