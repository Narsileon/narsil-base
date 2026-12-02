<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Narsil\Base\Models\AiPrompt;
use Narsil\Base\Models\User;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(AiPrompt::TABLE);
    }

    /**
     * @return void
     */
    public function up(): void
    {
        $table = AiPrompt::TABLE;

        if (!Schema::hasTable($table))
        {
            Schema::create($table, function (Blueprint $blueprint)
            {
                $blueprint
                    ->id(AiPrompt::ID);
                $blueprint
                    ->string(AiPrompt::TYPE)
                    ->unique();
                $blueprint
                    ->text(AiPrompt::INSTRUCTIONS);
                $blueprint
                    ->text(AiPrompt::PROMPT);
                $blueprint
                    ->timestamp(AiPrompt::CREATED_AT)
                    ->nullable();
                $blueprint
                    ->foreignId(AiPrompt::CREATED_BY)
                    ->nullable()
                    ->constrained(User::TABLE, User::ID)
                    ->nullOnDelete();
                $blueprint
                    ->timestamp(AiPrompt::UPDATED_AT)
                    ->nullable();
                $blueprint
                    ->foreignId(AiPrompt::UPDATED_BY)
                    ->nullable()
                    ->constrained(User::TABLE, User::ID)
                    ->nullOnDelete();
            });
        }
    }

    #endregion
};
