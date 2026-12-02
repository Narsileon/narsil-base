<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\Input;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Narsil\Base\Http\Data\Forms\Inputs\AssetInputData;
use Narsil\Base\Services\Assets\AssetOptionService;

#endregion

final class InputAsset extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $element
     * @param mixed $id
     * @param mixed $input
     * @param string|null $cropName
     * @param array $crops
     * @param mixed $languages
     * @param string|null $name
     * @param array $options
     * @param array<string,mixed> $translationValues
     * @param mixed $value
     *
     * @return void
     */
    public function __construct(
        mixed $element,
        mixed $id,
        mixed $input,
        ?string $cropName = null,
        array $crops = [],
        mixed $languages = [],
        ?string $name = null,
        array $options = [],
        array $translationValues = [],
        mixed $value = null,
    ) {
        $this->cropName = $cropName ?? Arr::get($input, AssetInputData::CROP_NAME);
        $this->crops = $crops ?: Arr::get($input, AssetInputData::CROPS, []);
        $this->id = $id;
        $this->name = $name ?? (string) $id;
        $this->options = $this->getOptions($translationValues, $value);
        $this->required = (bool) ($element->required ?? false);
        $this->translatable = (bool) ($element->translatable ?? false);
        $this->value = $value;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string|null
     */
    public readonly ?string $cropName;

    /**
     * @var array<string,mixed>
     */
    public readonly array $crops;

    /**
     * @var mixed
     */
    public readonly mixed $id;

    /**
     * @var string
     */
    public readonly string $name;

    /**
     * @var array
     */
    public readonly array $options;

    /**
     * @var boolean
     */
    public readonly bool $required;

    /**
     * @var bool
     */
    public readonly bool $translatable;

    /**
     * @var mixed
     */
    public readonly mixed $value;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.input.input-asset');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $translationValues
     * @param mixed $value
     *
     * @return array
     */
    private function getOptions(array $translationValues, mixed $value): array
    {
        $translatedValues = collect($translationValues)
            ->values()
            ->all();

        return app(AssetOptionService::class)
            ->selected([$value, ...$translatedValues]);
    }

    #endregion

}
