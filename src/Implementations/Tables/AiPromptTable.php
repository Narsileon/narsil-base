<?php

declare(strict_types=1);

namespace Narsil\Base\Implementations\Tables;

#region USE

use Narsil\Base\Http\Data\TanStackTables\Columns\TextColumn;
use Narsil\Base\Implementations\Table;
use Narsil\Base\Models\AiPrompt;

#endregion

class AiPromptTable extends Table
{
    #region CONSTRUCTOR

    /**
     * @return void
     */
    public function __construct()
    {
        parent::__construct(AiPrompt::TABLE);
    }

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function columns(): array
    {
        return [
            TextColumn::make(
                id: AiPrompt::TYPE,
                visibility: true,
            ),
            TextColumn::make(
                id: AiPrompt::UPDATED_AT,
                visibility: true,
            ),
        ];
    }

    #endregion
}
