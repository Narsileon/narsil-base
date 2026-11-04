<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Support\ServiceProvider;

#endregion

final class ConfigServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/narsil.php' => config_path('narsil.php'),
        ], 'narsil-config');
    }

    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/narsil.php', 'narsil');
    }

    #endregion
}
