<?php

declare(strict_types=1);

namespace Narsil\Base\Contracts;

interface DefinesAiPrompt extends Action
{
    #region PUBLIC METHODS

    /**
     * @return array{instructions:string,prompt:string,type:string}
     */
    public static function promptDefinition(): array;

    #endregion
}
