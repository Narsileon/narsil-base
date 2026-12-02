<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Ui\Form;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;

#endregion

final class FormTabs extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $formData
     * @param mixed $languages
     * @param mixed $sidebar
     * @param mixed $steps
     * @param mixed $defaultLanguage
     * @param string|null $model
     * @param mixed $options
     *
     * @return void
     */
    public function __construct(
        array $formData = [],
        mixed $languages = [],
        mixed $steps = [],
        mixed $sidebar = null,
        mixed $defaultLanguage = null,
        ?string $model = null,
        mixed $options = []
    ) {
        $this->defaultLanguage = $defaultLanguage;
        $this->formData = $formData;
        $this->hasBlameData = Arr::get($formData, 'created_at') || Arr::get($formData, 'updated_at');
        $this->languages = $languages;
        $this->model = $model;
        $this->options = $options;
        $this->sidebar = $sidebar;
        $this->steps = $this->getSteps($formData, $steps, $sidebar);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $defaultLanguage;

    /**
     * @var array<string,mixed>
     */
    public readonly array $formData;

    /**
     * @var boolean
     */
    public readonly bool $hasBlameData;

    /**
     * @var mixed
     */
    public readonly mixed $languages;

    /**
     * @var string|null
     */
    public readonly ?string $model;

    /**
     * @var mixed
     */
    public readonly mixed $options;

    /**
     * @var mixed
     */
    public readonly mixed $sidebar;

    /**
     * @var mixed
     */
    public readonly mixed $steps;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.ui.form.form-tabs');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $formData
     * @param mixed $steps
     * @param mixed $sidebar
     *
     * @return array<int,array<string,mixed>>
     */
    private function getSteps(array $formData, mixed $steps, mixed $sidebar): array
    {
        $sourceSteps = [];

        if (is_iterable($steps))
        {
            foreach ($steps as $step)
            {
                $sourceSteps[] = $step;
            }
        }

        if ($sidebar)
        {
            $sourceSteps[] = $sidebar;
        }

        $resolvedSteps = [];

        foreach ($sourceSteps as $step)
        {
            $stepId = Arr::get($step, 'id', $step->id ?? null);
            $elements = [];
            $stepElements = Arr::get($step, 'elements', $step->elements ?? []);

            if (is_iterable($stepElements))
            {
                foreach ($stepElements as $element)
                {
                    $elementId = Arr::get($element, 'id', $element->id ?? null);
                    $nestedElements = Arr::get($element, 'elements', $element->elements ?? null);

                    $elements[] = [
                        'element' => $element,
                        'id' => $elementId,
                        'isFieldset' => is_iterable($nestedElements),
                        'value' => Arr::get($formData, $elementId),
                    ];
                }
            }

            $resolvedSteps[] = [
                'elements' => $elements,
                'id' => $stepId,
                'isSidebar' => $stepId === 'sidebar',
                'label' => Arr::get($step, 'label', $step->label ?? ''),
            ];
        }

        return $resolvedSteps;
    }

    #endregion
}
