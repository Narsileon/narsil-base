<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Requests;

#region USE

use Narsil\Base\Contracts\Requests\TanStackTableFormRequest as Contract;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Models\Users\TanStackTable;
use Narsil\Base\Validation\FormRule;

#endregion

class TanStackTableFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        $table = $this->route('table');

        return !$table || $table->{TanStackTable::USER_ID} === $this->user()->getAuthIdentifier();
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            TanStackTable::COLUMN_FILTERS => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::COLUMN_ORDER => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::COLUMN_VISIBILITY => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::GLOBAL_FILTER => [
                FormRule::STRING,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::NAME => [
                FormRule::STRING,
                FormRule::SOMETIMES,
            ],
            TanStackTable::PAGE_SIZE => [
                FormRule::INTEGER,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::PRESET_UUID => [
                FormRule::STRING,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::ROW_SELECTION => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
            TanStackTable::SORTING => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
        ];
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $attributes = [];

        foreach (
            [
                TanStackTable::COLUMN_FILTERS,
                TanStackTable::COLUMN_ORDER,
                TanStackTable::COLUMN_VISIBILITY,
                TanStackTable::ROW_SELECTION,
                TanStackTable::SORTING,
            ] as $key
        ) {
            $value = $this->input($key);

            if (is_string($value))
            {
                $attributes[$key] = json_decode($value, true) ?: [];
            }
        }

        $this->merge($attributes);
    }

    #endregion
}
