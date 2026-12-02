<?php

declare(strict_types=1);

namespace Narsil\Base\Database\Seeders;

#region USE

use Illuminate\Database\Seeder;
use Narsil\Base\Contracts\DefinesAiPrompt;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Narsil;

#endregion

final class AiPromptSeeder extends Seeder
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function run(): void
    {
        foreach (app(Narsil::class)->actions() as $action)
        {
            if (is_subclass_of($action, DefinesAiPrompt::class))
            {
                $definition = $action::promptDefinition();

                AiPrompt::query()->firstOrCreate(
                    [AiPrompt::TYPE => $definition[AiPrompt::TYPE]],
                    [
                        AiPrompt::INSTRUCTIONS => $definition[AiPrompt::INSTRUCTIONS],
                        AiPrompt::PROMPT => $definition[AiPrompt::PROMPT],
                    ],
                );
            }
        }
    }

    #endregion
}
