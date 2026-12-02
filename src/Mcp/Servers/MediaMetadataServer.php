<?php

declare(strict_types=1);

namespace Narsil\Base\Mcp\Servers;

#region USE

use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Narsil\Base\Mcp\Tools\GenerateImageMetadata;

#endregion

#[Name('Narsil Media Metadata')]
#[Instructions('Generate metadata suggestions for editors to review.')]
final class MediaMetadataServer extends Server
{
    #region PROPERTIES

    /**
     * @var class-string[]
     */
    protected array $tools = [
        GenerateImageMetadata::class,
    ];

    #endregion
}
