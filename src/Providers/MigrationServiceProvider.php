<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Database\Events\MigrationsEnded;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Narsil\Base\Models\Policies\Permission;

#endregion

final class MigrationServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');

        Event::listen(MigrationsEnded::class, function (): void
        {
            Cache::flush();

            if (Schema::hasTable(Permission::TABLE))
            {
                Artisan::call('narsil:sync-permissions');
            }
        });
    }

    #endregion
}
