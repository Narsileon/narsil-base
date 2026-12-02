<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\Input;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;

#endregion

final class InputTree extends Component
{
    #region CONSTRUCTOR

    /**
     * @param string $id
     * @param string $name
     * @param mixed $value
     * @param boolean $rootExclusive
     * @param array $menu
     * @param string|null $menuLabel
     *
     * @return void
     */
    public function __construct(
        string $id,
        string $name,
        mixed $value = [],
        bool $rootExclusive = false,
        array $menu = [],
        ?string $menuLabel = null,
    ) {
        $this->id = $id;
        $this->items = $this->flattenItems(is_array($value) ? $value : []);
        $this->menu = $menu;
        $this->menuLabel = $menuLabel ?? trans('narsil::ui.menu');
        $this->name = $name;
        $this->rootExclusive = $rootExclusive;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string
     */
    public readonly string $id;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $items;

    /**
     * @var array
     */
    public readonly array $menu;

    /**
     * @var string
     */
    public readonly string $menuLabel;

    /**
     * @var string
     */
    public readonly string $name;

    /**
     * @var boolean
     */
    public readonly bool $rootExclusive;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.input.input-tree');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<int,mixed> $items
     * @param mixed $parentId
     * @param integer $depth
     *
     * @return array<int,array<string,mixed>>
     */
    private function flattenItems(array $items, mixed $parentId = null, int $depth = 0): array
    {
        $flattenedItems = [];

        foreach ($items as $item)
        {
            if (!is_array($item) || !Arr::exists($item, 'id'))
            {
                continue;
            }

            $children = $item['children'] ?? [];
            $item['depth'] = $depth;
            $item['parent_id'] = $parentId;
            unset($item['children']);
            $flattenedItems[] = $item;

            if (is_array($children))
            {
                $flattenedItems = [
                    ...$flattenedItems,
                    ...$this->flattenItems($children, $item['id'], $depth + 1),
                ];
            }
        }

        return $flattenedItems;
    }

    #endregion
}
