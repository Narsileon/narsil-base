<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Blocks\ImageEditor;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Narsil\Base\Http\Data\OptionData;

#endregion

final class ImageEditorRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param bool $reset
     * @param bool $transform
     *
     * @return void
     */
    public function __construct(bool $reset = true, bool $transform = false)
    {
        $this->aspectRatios = $this->getAspectRatios();
        $this->ratioId = 'image-editor-ratio-' . Str::uuid();
        $this->reset = $reset;
        $this->transform = $transform;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var OptionData[]
     */
    public readonly array $aspectRatios;

    /**
     * @var string
     */
    public readonly string $ratioId;

    /**
     * @var bool
     */
    public readonly bool $reset;

    /**
     * @var bool
     */
    public readonly bool $transform;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.blocks.image-editor.image-editor-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param mixed $ratio
     *
     * @return OptionData|null
     */
    private function getAspectRatioOption(mixed $ratio): ?OptionData
    {
        $option = null;

        if (is_string($ratio) && preg_match('/^([1-9][0-9]*):([1-9][0-9]*)$/', $ratio, $parts))
        {
            $value = (float) $parts[1] / (float) $parts[2];

            if (is_finite($value) && $value > 0)
            {
                $option = new OptionData(label: $ratio, value: (string) $value);
            }
        }

        return $option;
    }

    /**
     * @return OptionData[]
     */
    private function getAspectRatios(): array
    {
        $options = [
            new OptionData(label: trans('narsil::ui.free'), value: 'free'),
        ];

        $ratios = Config::get('narsil.images.aspect_ratios', []);

        if (is_array($ratios))
        {
            foreach ($ratios as $ratio)
            {
                $option = $this->getAspectRatioOption($ratio);

                if ($option !== null)
                {
                    $options[] = $option;
                }
            }
        }

        return $options;
    }

    #endregion
}
