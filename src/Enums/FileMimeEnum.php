<?php

declare(strict_types=1);

namespace Narsil\Base\Enums;

#region USE

use Narsil\Base\Traits\Enumerable;

#endregion

enum FileMimeEnum: string
{
    use Enumerable;

    #region CASES

    /**
     * @var string
     */
    case IMAGE_JPEG = 'image/jpeg';
    /**
     * @var string
     */
    case IMAGE_PNG = 'image/png';
    /**
     * @var string
     */
    case IMAGE_WEBP = 'image/webp';
    /**
     * @var string
     */
    case VIDEO_ALL = 'video/*';
    /**
     * @var string
     */
    case VIDEO_MP4 = 'video/mp4';
    /**
     * @var string
     */
    case VIDEO_OGG = 'video/ogg';
    /**
     * @var string
     */
    case VIDEO_QUICKTIME = 'video/quicktime';
    /**
     * @var string
     */
    case VIDEO_WEBM = 'video/webm';

    #endregion
}
