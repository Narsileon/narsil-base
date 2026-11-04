<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Data\Forms\Inputs;

#region USE

use Narsil\Base\Http\Data\Forms\InputData;

#endregion

/**
 * @property string|null $cropName The name of the crop input.
 * @property array $crops The saved crops.
 * @property string $defaultValue The value of the "default value" attribute.
 */
class AssetInputData extends InputData
{
    #region CONSTRUCTOR

    /**
     * @param string|null $cropName The name of the crop input.
     * @param array $crops The saved crops.
     * @param string $defaultValue The value of the "default value" attribute.
     *
     * @return void
     */
    public function __construct(
        string $defaultValue = '',
        ?string $cropName = null,
        array $crops = [],
    ) {
        $this->set(self::CROP_NAME, $cropName);
        $this->set(self::CROPS, $crops);
        $this->set(self::DEFAULT_VALUE, $defaultValue);

        parent::__construct(static::TYPE);
    }

    #endregion

    #region CONSTANTS

    /**
     * The name of the "crop name" attribute.
     *
     * @var string
     */
    final public const CROP_NAME = 'cropName';

    /**
     * The name of the "crops" attribute.
     *
     * @var string
     */
    final public const CROPS = 'crops';

    /**
     * The name of the "type" attribute.
     *
     * @var string
     */
    final public const TYPE = 'asset';

    #endregion
}
