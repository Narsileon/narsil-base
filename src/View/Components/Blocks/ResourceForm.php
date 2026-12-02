<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Narsil\Base\Http\Data\Forms\FormStepData;

#endregion

final class ResourceForm extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $formData
     * @param mixed $form
     *
     * @return void
     */
    public function __construct(
        array $formData,
        mixed $form,
    ) {
        $steps = $this->getSteps($form);

        $this->formData = $formData;
        $this->form = $form;
        $this->hasModel = Arr::get($formData, 'id') !== null;
        $this->hasBlameData = Arr::get($formData, 'created_at') || Arr::get($formData, 'updated_at');
        $this->sidebar = $this->getSidebar($steps);
        $this->sidebarElements = $this->getSidebarElements($this->sidebar, $formData);
        $this->steps = $this->getStandardSteps($steps);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $form;

    /**
     * @var array<string,mixed>
     */
    public readonly array $formData;

    /**
     * @var boolean
     */
    public readonly bool $hasBlameData;

    /**
     * @var boolean
     */
    public readonly bool $hasModel;

    /**
     * @var mixed
     */
    public readonly mixed $sidebar;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $sidebarElements;

    /**
     * @var array
     */
    public readonly array $steps;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.resource-form');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array $steps
     *
     * @return mixed
     */
    private function getSidebar(array $steps): mixed
    {
        $sidebar = collect($steps)
            ->firstWhere('id', 'sidebar');

        if (!$sidebar)
        {
            $sidebar = new FormStepData(
                id: 'sidebar',
                label: trans('narsil::ui.sidebar'),
            );
        }

        return $sidebar;
    }

    /**
     * @param mixed $sidebar
     * @param array<string,mixed> $formData
     *
     * @return array<int,array<string,mixed>>
     */
    private function getSidebarElements(mixed $sidebar, array $formData): array
    {
        $elements = Arr::get($sidebar, 'elements', $sidebar->elements ?? []);
        $sidebarElements = [];

        if (!is_iterable($elements))
        {
            return $sidebarElements;
        }

        foreach ($elements as $element)
        {
            $elementId = Arr::get($element, 'id', $element->id ?? null);
            $sidebarElements[] = [
                'element' => $element,
                'value' => Arr::get($formData, $elementId),
            ];
        }

        return $sidebarElements;
    }

    /**
     * @param array $steps
     *
     * @return array
     */
    private function getStandardSteps(array $steps): array
    {
        return collect($steps)
            ->reject(function ($step): bool
            {
                return ($step->id ?? null) === 'sidebar';
            })
            ->values()
            ->all();
    }

    /**
     * @param mixed $form
     *
     * @return array
     */
    private function getSteps(mixed $form): array
    {
        $steps = Arr::get($form, 'steps', $form->steps ?? []);

        return is_array($steps) ? $steps : [];
    }

    #endregion
}
