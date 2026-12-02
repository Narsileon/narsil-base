<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Models\User;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(Asset::TABLE))
        {
            $this->createAssetsTable();
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(Asset::TABLE);
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return void
     */
    private function createAssetsTable(): void
    {
        Schema::create(Asset::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(Asset::UUID)
                ->primary();
            $blueprint
                ->string(Asset::PATH)
                ->index();
            $blueprint
                ->unsignedInteger(Asset::HEIGHT)
                ->nullable();
            $blueprint
                ->unsignedInteger(Asset::WIDTH)
                ->nullable();
            $blueprint
                ->jsonb(Asset::ALT)
                ->nullable();
            $blueprint
                ->jsonb(Asset::CAPTION)
                ->nullable();
            $blueprint
                ->jsonb(Asset::SOURCES)
                ->nullable();
            $blueprint
                ->timestamp(Asset::CREATED_AT)
                ->nullable();
            $blueprint
                ->foreignId(Asset::CREATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
            $blueprint
                ->timestamp(Asset::UPDATED_AT)
                ->nullable();
            $blueprint
                ->foreignId(Asset::UPDATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
        });
    }

    #endregion
};
