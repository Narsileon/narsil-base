<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\PersonalAccessToken;

#endregion

return new class() extends Migration
{
    #region CONSTANTS

    /**
     * @var string
     */
    private const ABILITIES = 'abilities';

    /**
     * @var string
     */
    private const EXPIRES_AT = 'expires_at';

    /**
     * @var string
     */
    private const LAST_USED_AT = 'last_used_at';

    /**
     * @var string
     */
    private const NAME = 'name';

    /**
     * @var string
     */
    private const TOKEN = 'token';

    /**
     * @var string
     */
    private const TOKENABLE = 'tokenable';

    #endregion

    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(new PersonalAccessToken()->getTable());
    }

    /**
     * @return void
     */
    public function up(): void
    {
        $table = new PersonalAccessToken()->getTable();

        if (!Schema::hasTable($table))
        {
            Schema::create($table, function (Blueprint $blueprint): void
            {
                $blueprint->id();
                $blueprint->morphs(self::TOKENABLE);
                $blueprint->text(self::NAME);
                $blueprint->string(self::TOKEN, 64)->unique();
                $blueprint->text(self::ABILITIES)->nullable();
                $blueprint->timestamp(self::LAST_USED_AT)->nullable();
                $blueprint->timestamp(self::EXPIRES_AT)->nullable()->index();
                $blueprint->timestamps();
            });
        }
    }

    #endregion
};
