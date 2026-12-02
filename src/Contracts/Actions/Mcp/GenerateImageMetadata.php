<?php

declare(strict_types=1);

namespace Narsil\Base\Contracts\Actions\Mcp;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Base\Models\Storages\Asset;

#endregion

interface GenerateImageMetadata extends Action
{
    #region CONSTANTS

    /**
     * @var array<string,int>
     */
    public const FIELDS = [
        Asset::ALT => 255,
        Asset::CAPTION => 255,
    ];

    #endregion

    #region PUBLIC METHODS

    /**
     * @param Asset $asset
     * @param string $language
     *
     * @return array<string,string>
     */
    public function run(Asset $asset, string $language): array;

    #endregion
}
