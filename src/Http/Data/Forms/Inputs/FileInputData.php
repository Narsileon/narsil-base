<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Data\Forms\Inputs;

#region USE

use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\InputData;

#endregion

/**
 * @property string $accept The value of the "accept" attribute.
 * @property string $defaultValue The value of the "default value" attribute.
 * @property string $fileName The value of the "file name" attribute.
 * @property boolean $imageEditor The value of the "image editor" attribute.
 * @property string $previewUrl The value of the "preview url" attribute.
 */
class FileInputData extends InputData
{
    #region CONSTRUCTOR

    /**
     * @param string $defaultValue The value of the "default value" attribute.
     * @param string $accept The value of the "accept" attribute.
     *
     * @return void
     */
    public function __construct(
        string $defaultValue = '',
        string $accept = '*',
    ) {
        $this->set(self::ACCEPT, $accept);
        $this->set(self::DEFAULT_VALUE, $defaultValue);

        parent::__construct(static::TYPE);
    }

    #endregion

    #region CONSTANTS

    /**
     * The name of the "accept" attribute.
     *
     * @var string
     */
    final public const ACCEPT = 'accept';

    /**
     * The name of the "file name" attribute.
     *
     * @var string
     */
    final public const FILE_NAME = 'fileName';

    /**
     * The name of the "image editor" attribute.
     *
     * @var string
     */
    final public const IMAGE_EDITOR = 'imageEditor';

    /**
     * The name of the "preview url" attribute.
     *
     * @var string
     */
    final public const PREVIEW_URL = 'previewUrl';

    /**
     * The name of the "type" attribute.
     *
     * @var string
     */
    final public const TYPE = 'file';

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public static function getInputForm(?string $prefix = null): array
    {
        return [
            new FieldData(
                id: static::ACCEPT,
                prefix: $prefix,
                input: new TextInputData(),
            ),
        ];
    }

    #endregion
}
