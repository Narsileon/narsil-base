<?php

declare(strict_types=1);

#region USE

use Laravel\Mcp\Facades\Mcp;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Narsil\Base\Mcp\Servers\MediaMetadataServer;

#endregion

Mcp::web('/mcp/narsil/media-metadata', MediaMetadataServer::class)
    ->middleware(['auth:sanctum', 'verified', CheckAbilities::class . ':metadata:generate', 'throttle:10,1,narsil-metadata:']);
