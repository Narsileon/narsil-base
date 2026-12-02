<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\Checkboxes;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;

#endregion

final class CheckboxesRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $disabled
     * @param mixed $id
     * @param mixed $name
     * @param mixed $options
     * @param mixed $values
     *
     * @return void
     */
    public function __construct(
        mixed $disabled = false,
        mixed $id = null,
        mixed $name = null,
        mixed $options = [],
        mixed $values = [],
    ) {
        $this->disabled = $disabled;
        $this->id = $id;
        $this->name = $name;
        $options = $this->normalizeOptions($options);
        $this->options = $options;
        $this->optionValues = $this->getOptionValues($options);
        $this->selectedValues = $this->getSelectedValues($values);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var mixed
     */
    public readonly mixed $disabled;

    /**
     * @var mixed
     */
    public readonly mixed $id;

    /**
     * @var mixed
     */
    public readonly mixed $name;

    /**
     * @var mixed
     */
    public readonly mixed $options;

    /**
     * @var string[]
     */
    public readonly array $optionValues;

    /**
     * @var string[]
     */
    public readonly array $selectedValues;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.checkboxes.checkboxes-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param mixed $options
     *
     * @return string[]
     */
    private function getOptionValues(mixed $options): array
    {
        $values = [];

        foreach ((array) $options as $option)
        {
            $optionValue = Arr::get($option, 'value', $option->value ?? null);
            $optionValues = is_array($optionValue) ? $optionValue : [$optionValue];

            foreach ($optionValues as $value)
            {
                $value = (string) $value;

                if (!in_array($value, $values, true))
                {
                    $values[] = $value;
                }
            }
        }

        return $values;
    }

    /**
     * @param mixed $values
     *
     * @return string[]
     */
    private function getSelectedValues(mixed $values): array
    {
        $selectedValues = [];

        if (!is_iterable($values))
        {
            $values = [];
        }

        foreach ($values as $value)
        {
            $value = Arr::get(
                Arr::accessible($value) ? $value : (array) $value,
                'id',
                Arr::get($value, 'uuid', $value->uuid ?? $value),
            );
            $value = (string) $value;

            if (!in_array($value, $selectedValues, true))
            {
                $selectedValues[] = $value;
            }
        }

        return $selectedValues;
    }

    /**
     * @param mixed $options
     *
     * @return array<int,array<string,mixed>>
     */
    private function normalizeOptions(mixed $options): array
    {
        $normalizedOptions = [];

        if (!is_iterable($options))
        {
            return $normalizedOptions;
        }

        foreach ($options as $option)
        {
            $normalizedOptions[] = [
                'label' => Arr::get($option, 'label', $option->label ?? ''),
                'value' => Arr::get($option, 'value', $option->value ?? null),
            ];
        }

        return $normalizedOptions;
    }

    #endregion
}
