<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\Combobox;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\Component;

#endregion

final class ComboboxRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param boolean $clearable
     * @param boolean $disabled
     * @param boolean $displayValue
     * @param string|null $fetchRoute
     * @param array<string,mixed> $fetchParams
     * @param string|null $id
     * @param integer $minSearchLength
     * @param string|null $model
     * @param boolean $multiple
     * @param string $name
     * @param array<int,mixed> $options
     * @param string|null $placeholder
     * @param string|null $reload
     * @param boolean $renderLabel
     * @param boolean $required
     * @param mixed $value
     * @param array<int,string> $clearOnReload
     * @param string $valuePath
     *
     * @return void
     */
    public function __construct(
        bool $clearable = false,
        bool $disabled = false,
        bool $displayValue = true,
        ?string $fetchRoute = null,
        array $fetchParams = [],
        ?string $id = null,
        int $minSearchLength = 3,
        ?string $model = null,
        bool $multiple = false,
        string $name = '',
        array $options = [],
        ?string $placeholder = null,
        ?string $reload = null,
        bool $renderLabel = false,
        bool $required = false,
        mixed $value = null,
        array $clearOnReload = [],
        string $valuePath = 'value',
    ) {
        $this->clearable = $clearable;
        $this->clearOnReload = $clearOnReload;
        $this->disabled = $disabled;
        $this->displayValue = $displayValue;
        $this->dropdownId = $this->getDropdownId($id);
        $this->fetchUrl = $this->getFetchUrl($fetchRoute, $fetchParams);
        $this->id = $id;
        $this->initialValue = $this->normalizeValue($multiple, $value);
        $this->minSearchLength = $minSearchLength;
        $this->model = $model;
        $this->multiple = $multiple;
        $this->name = $name;
        $this->valuePath = $valuePath;
        $this->normalizedOptions = $this->normalizeOptions($options);
        $this->placeholder = $this->normalizePlaceholder($placeholder);
        $this->reload = $reload;
        $this->renderLabel = $renderLabel;
        $this->required = $required;
        $this->virtualized = $this->isVirtualized($this->normalizedOptions);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var boolean
     */
    public readonly bool $clearable;

    /**
     * @var array<int,string>
     */
    public readonly array $clearOnReload;

    /**
     * @var boolean
     */
    public readonly bool $disabled;

    /**
     * @var boolean
     */
    public readonly bool $displayValue;

    /**
     * @var string
     */
    public readonly string $dropdownId;

    /**
     * @var string|null
     */
    public readonly ?string $fetchUrl;

    /**
     * @var string|null
     */
    public readonly ?string $id;

    /**
     * @var array<int,string>|string
     */
    public readonly array|string $initialValue;

    /**
     * @var integer
     */
    public readonly int $minSearchLength;

    /**
     * @var string|null
     */
    public readonly ?string $model;

    /**
     * @var boolean
     */
    public readonly bool $multiple;

    /**
     * @var string
     */
    public readonly string $name;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $normalizedOptions;

    /**
     * @var string|null
     */
    public readonly ?string $placeholder;

    /**
     * @var string|null
     */
    public readonly ?string $reload;

    /**
     * @var boolean
     */
    public readonly bool $renderLabel;

    /**
     * @var boolean
     */
    public readonly bool $required;

    /**
     * @var string
     */
    public readonly string $valuePath;

    /**
     * @var boolean
     */
    public readonly bool $virtualized;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return string
     */
    public function render(): string
    {
        return 'narsil::components.blocks.combobox.combobox-root';
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param string|null $id
     *
     * @return string
     */
    private function getDropdownId(?string $id): string
    {
        if (preg_match_all('/__BUILDER_INDEX_(\d+)__/', (string) $id, $matches))
        {
            $depth = Arr::last($matches[1]);

            return "dropdown-__BUILDER_UUID_{$depth}__-" . $id;
        }

        if (Str::contains((string) $id, '__ARRAY_INDEX__') || Str::contains((string) $id, '__ROW__'))
        {
            return 'dropdown-' . $id;
        }

        return (string) Str::uuid();
    }

    /**
     * @param string|null $fetchRoute
     * @param array<string,mixed> $fetchParams
     *
     * @return string|null
     */
    private function getFetchUrl(?string $fetchRoute, array $fetchParams): ?string
    {
        $fetchUrl = null;

        if (filled($fetchRoute))
        {
            $fetchUrl = route($fetchRoute, $fetchParams);
        }

        return $fetchUrl;
    }

    /**
     * @param array<int,array<string,mixed>> $options
     *
     * @return boolean
     */
    private function isVirtualized(array $options): bool
    {
        return count($options) > 50;
    }

    /**
     * @param mixed $label
     * @param mixed $value
     *
     * @return string
     */
    private function normalizeOptionLabel(mixed $label, mixed $value): string
    {
        if (is_array($label) || is_object($label))
        {
            $translations = (array) $label;
            $label = $translations[app()->getLocale()] ?? Arr::first($translations, default: false);
        }

        if ($label === null || $label === '')
        {
            $label = $value;
        }

        return (string) $label;
    }

    /**
     * @param array<int,mixed> $options
     *
     * @return array<int,array<string,mixed>>
     */
    private function normalizeOptions(array $options): array
    {
        $normalizedOptions = [];

        foreach ($options as $option)
        {
            $value = Arr::pluck([$option], $this->valuePath)[0] ?? '';
            $label = is_array($option) ? ($option['label'] ?? $value) : ($option->label ?? $value);
            $searchLabel = is_array($option) ? ($option['searchLabel'] ?? $label) : ($option->searchLabel ?? $label);
            $normalizedLabel = $this->normalizeOptionLabel($label, $value);
            $normalizedSearchLabel = $this->normalizeOptionLabel($searchLabel, $value);

            $normalizedOptions[] = [
                'imageUrl' => Arr::get($option, 'imageUrl', $option->imageUrl ?? null),
                'label' => $normalizedLabel,
                'preview' => Arr::get($option, 'preview', $option->preview ?? null),
                'searchLabel' => Str::of($normalizedSearchLabel)->stripTags()->toString(),
                'value' => (string) $value,
            ];
        }

        return $normalizedOptions;
    }

    /**
     * @param string|null $placeholder
     *
     * @return string|null
     */
    private function normalizePlaceholder(?string $placeholder): ?string
    {
        return filled($placeholder) ? $placeholder : null;
    }

    /**
     * @param boolean $multiple
     * @param mixed $value
     *
     * @return array<int,string>|string
     */
    private function normalizeValue(bool $multiple, mixed $value): array|string
    {
        if (!$multiple)
        {
            return (string) ($value ?? '');
        }

        if (is_array($value))
        {
            return Arr::map($value, static function (mixed $item): string
            {
                return (string) $item;
            });
        }

        if ($value)
        {
            return [(string) $value];
        }

        return [];
    }

    #endregion
}
