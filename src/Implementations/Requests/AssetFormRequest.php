<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\AssetFormRequest as Contract;
use Narsil\Base\Enums\FileMimeEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Validation\FormRule;

#endregion

class AssetFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            Asset::ATTRIBUTE_FILE => [
                FormRule::requiredIf(!$this->route('asset')),
                FormRule::FILE,
                FormRule::mimetypes([
                    FileMimeEnum::IMAGE_JPEG->value,
                    FileMimeEnum::IMAGE_PNG->value,
                    FileMimeEnum::IMAGE_WEBP->value,
                    FileMimeEnum::VIDEO_ALL->value,
                ]),
                FormRule::max(51200),
            ],
            Asset::ALT => [
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
                FormRule::LIST,
            ],
            Asset::ALT . '.*' => [
                FormRule::NULLABLE,
                FormRule::STRING,
                FormRule::max(255),
            ],
            Asset::CAPTION => [
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
                FormRule::LIST,
            ],
            Asset::CAPTION . '.*' => [
                FormRule::NULLABLE,
                FormRule::STRING,
                FormRule::max(255),
            ],
        ];
    }

    #endregion
}
