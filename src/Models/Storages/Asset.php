<?php

declare(strict_types=1);

namespace Narsil\Base\Models\Storages;

#region USE

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Policies\AssetPolicy;
use Narsil\Base\Services\Assets\AssetImageService;
use Narsil\Base\Traits\Blameable;
use Narsil\Base\Traits\HasTranslations;
use Narsil\Base\Traits\HasUuidPrimaryKey;

#endregion

#[UsePolicy(AssetPolicy::class)]
class Asset extends Model
{
    use Blameable;
    use HasTranslations;
    use HasUuidPrimaryKey;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->appends = [
            self::ATTRIBUTE_EXTENSION,
            self::ATTRIBUTE_FILENAME,
            self::ATTRIBUTE_RESPONSIVE,
        ];

        $this->casts = [
            self::HEIGHT => 'integer',
            self::SOURCES => 'array',
            self::WIDTH => 'integer',
        ];

        $this->fillable = [
            self::ALT,
            self::CAPTION,
            self::HEIGHT,
            self::PATH,
            self::SOURCES,
            self::WIDTH,
        ];

        $this->translatable = [
            self::ALT,
            self::CAPTION,
        ];

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'public.assets';

    #region • COLUMNS

    /**
     * The name of the "alt" column.
     *
     * @var string
     */
    final public const ALT = 'alt';

    /**
     * The name of the "caption" column.
     *
     * @var string
     */
    final public const CAPTION = 'caption';

    /**
     * The name of the "height" column.
     *
     * @var string
     */
    final public const HEIGHT = 'height';

    /**
     * The name of the "path" column.
     *
     * @var string
     */
    final public const PATH = 'path';

    /**
     * The name of the "sources" column.
     *
     * @var string
     */
    final public const SOURCES = 'sources';

    /**
     * The name of the "width" column.
     *
     * @var string
     */
    final public const WIDTH = 'width';

    #endregion

    #region • ATTRIBUTES

    /**
     * The name of the "extension" attribute.
     *
     * @var string
     */
    final public const ATTRIBUTE_EXTENSION = 'extension';

    /**
     * The name of the "file" attribute.
     *
     * @var string
     */
    final public const ATTRIBUTE_FILE = 'file';

    /**
     * The name of the "filename" attribute.
     *
     * @var string
     */
    final public const ATTRIBUTE_FILENAME = 'filename';

    /**
     * The name of the "responsive" attribute.
     *
     * @var string
     */
    final public const ATTRIBUTE_RESPONSIVE = 'responsive';

    #endregion

    #endregion

    #region PROTECTED METHODS

    #region • ACCESSORS

    /**
     * @return Attribute
     */
    protected function extension(): Attribute
    {
        return Attribute::make(
            get: function ()
            {
                return pathinfo($this->{self::PATH}, PATHINFO_EXTENSION);
            },
        );
    }

    /**
     * @return Attribute
     */
    protected function filename(): Attribute
    {
        return Attribute::make(
            get: function ()
            {
                return pathinfo($this->{self::PATH}, PATHINFO_FILENAME);
            },
        );
    }

    /**
     * @return Attribute
     */
    protected function responsive(): Attribute
    {
        return Attribute::make(
            get: function (): ?array
            {
                return app(AssetImageService::class)
                    ->responsive($this->{self::SOURCES});
            },
        );
    }

    #endregion

    #endregion
}
