<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers;

#region USE

use Illuminate\Support\Arr;
use Illuminate\View\View;
use Narsil\Base\Contracts\Menus\Home;
use Narsil\Base\Contracts\Requests\HomeRequest;

#endregion

final class HomeController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param HomeRequest $request
     *
     * @return View
     */
    public function __invoke(HomeRequest $request): View
    {
        return $this->renderBlade('narsil::pages.home.index', [
            'items' => $this->getItems(),
        ]);
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getDescription(): string
    {
        return 'Narsil';
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return 'Narsil';
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return array
     */
    private function getItems(): array
    {
        return array_values(Arr::where(
            app(Home::class)->jsonSerialize(),
            static function (mixed $item): bool
            {
                return Arr::get($item, 'route', $item->route ?? null) !== 'narsil.home';
            },
        ));
    }

    #endregion
}
