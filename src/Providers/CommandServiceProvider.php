<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Support\ServiceProvider;
use Narsil\Base\Console\Commands\SyncPermissions;

#endregion

final class CommandServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->commands([
            SyncPermissions::class,
        ]);
    }

    #endregion
}
