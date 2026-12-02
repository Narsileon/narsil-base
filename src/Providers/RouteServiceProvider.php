<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Narsil\Base\Services\ModelRouteRegistrar;

#endregion

final class RouteServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/mcp.php');

        $this->loadRoutesFrom(__DIR__ . '/../../routes/web.php');

        Route::middleware(['web', 'narsil'])
            ->prefix('narsil')
            ->group(__DIR__ . '/../../routes/users.php');

        Route::middleware(['web', 'narsil', 'auth', 'verified'])
            ->prefix('narsil')
            ->group(function (): void
            {
                app(ModelRouteRegistrar::class)->register('Narsil\\Base\\');
            });
    }

    #endregion
}
