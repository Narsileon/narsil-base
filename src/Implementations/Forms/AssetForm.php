<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Narsil\Base\Contracts\Forms\AssetForm as Contract;
use Narsil\Base\Enums\FileMimeEnum;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\FileInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetImageService;
use Narsil\Base\Services\RouteService;

#endregion

class AssetForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model);

        $this
            ->enctype('multipart/form-data')
            ->routes(RouteService::getNames(Asset::TABLE));
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return string
     */
    protected function getPreviewUrl(): string
    {
        $url = '';

        $path = $this->model?->{Asset::PATH};

        if ($path && AssetImageService::supports($path))
        {
            $url = Storage::disk('public')->url($path);
        }

        return $url;
    }

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        return [
            new FormStepData(
                elements: [
                    new FieldData(
                        id: Asset::ATTRIBUTE_FILE,
                        required: !$this->model?->exists,
                        input: new FileInputData(
                            accept: Collection::make(FileMimeEnum::values())->implode(','),
                        )
                            ->set(FileInputData::IMAGE_EDITOR, true)
                            ->set(FileInputData::PREVIEW_URL, $this->getPreviewUrl())
                            ->set(FileInputData::FILE_NAME, File::File::basename($this->model?->{Asset::PATH} ?? '')),
                    ),
                    new FieldData(
                        id: Asset::ALT,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Asset::CAPTION,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
