<?php

declare(strict_types=1);

namespace Narsil\Base\Enums;

#region USE

use Narsil\Base\Traits\Enumerable;

#endregion

enum FileExtensionEnum: string
{
    use Enumerable;

    #region CASES

    /**
     * @var string
     */
    case GIF = 'gif';
    /**
     * @var string
     */
    case JPEG = 'jpeg';
    /**
     * @var string
     */
    case JPG = 'jpg';
    /**
     * @var string
     */
    case M4V = 'm4v';
    /**
     * @var string
     */
    case MOV = 'mov';
    /**
     * @var string
     */
    case MP4 = 'mp4';
    /**
     * @var string
     */
    case OGG = 'ogg';
    /**
     * @var string
     */
    case OGV = 'ogv';
    /**
     * @var string
     */
    case PNG = 'png';
    /**
     * @var string
     */
    case SVG = 'svg';
    /**
     * @var string
     */
    case WEBM = 'webm';
    /**
     * @var string
     */
    case WEBP = 'webp';

    #endregion
}
