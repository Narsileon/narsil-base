<?php

declare(strict_types=1);

namespace Narsil\Base\Providers;

#region USE

use Illuminate\Support\ServiceProvider;

#endregion

final class TranslationServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../../lang', 'narsil');

        $this->publishes([
            __DIR__ . '/../../lang' => lang_path('vendor/narsil'),
        ], 'narsil-lang');
    }

    #endregion
}
