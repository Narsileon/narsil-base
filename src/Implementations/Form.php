<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations;

#region USE

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Fluent;
use Illuminate\Support\Str;
use Locale;
use Narsil\Base\Contracts\Form as Contract;
use Narsil\Base\Enums\LocaleEnum;
use Narsil\Base\Http\Data\Forms\FieldStepData;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Narsil;

#endregion

abstract class Form extends Fluent implements Contract
{
    #region CONSTRUCTOR

    /**
     * @param Model|null $model
     *
     * @return void
     */
    public function __construct(?Model $model = null)
    {
        $this->set('model', $model);

        $defaultLanguage = Config::get('app.locale', LocaleEnum::ENGLISH->value);
        $languages = app(Narsil::class)->getLocales();

        $this
            ->defaultLanguage($defaultLanguage)
            ->languages($languages)
            ->steps($this->getSteps())
            ->submitLabel(trans('narsil::ui.save'));
    }

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function languages(array $locales): static
    {
        $options = [];

        foreach ($locales as $locale)
        {
            $label = Str::ucfirst(Locale::getDisplayName($locale, App::getLocale()));

            $options[] = new OptionData(
                label: $label,
                value: $locale
            );
        }

        $this->set('languages', $options);

        return $this;
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return FieldStepData[]
     */
    abstract protected function getSteps(): array;

    #endregion
}
