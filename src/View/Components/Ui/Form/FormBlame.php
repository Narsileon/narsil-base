<?php

declare(strict_types=1);

namespace Narsil\Base\View\Components\Ui\Form;

#region USE

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use DateTimeInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Illuminate\View\Component;

#endregion

final class FormBlame extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $data
     *
     * @return void
     */
    public function __construct(array $data = [])
    {
        $this->createdAt = $this->formatDate(Arr::get($data, 'created_at'));
        $this->creator = Arr::get($data, 'creator.full_name');
        $this->editor = Arr::get($data, 'editor.full_name') ?: $this->creator;
        $this->updatedAt = $this->formatDate(Arr::get($data, 'updated_at'));
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string|null
     */
    public readonly ?string $createdAt;

    /**
     * @var string|null
     */
    public readonly ?string $creator;

    /**
     * @var string|null
     */
    public readonly ?string $editor;

    /**
     * @var string|null
     */
    public readonly ?string $updatedAt;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil::components.ui.form.form-blame');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param DateTimeInterface|string|null $date
     *
     * @return string|null
     */
    private function formatDate(DateTimeInterface|string|null $date): ?string
    {
        $formatted = $date;

        if ($date instanceof DateTimeInterface || (is_string($date) && Str::isMatch('/^\d{4}-\d{2}-\d{2}(?:[T\s]|$)/', $date)))
        {
            try
            {
                $formatted = Carbon::parse($date)
                    ->locale(App::getLocale())
                    ->diffForHumans();
            }
            catch (InvalidFormatException $exception)
            {
                $formatted = $date;
            }
        }

        return $formatted;
    }

    #endregion
}
