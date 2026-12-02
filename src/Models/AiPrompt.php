<?php

declare(strict_types=1);

namespace Narsil\Base\Models;

#region USE

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Policies\AiPromptPolicy;
use Narsil\Base\Traits\Blameable;
use Narsil\Base\Traits\HasDatetimes;

#endregion

#[UsePolicy(AiPromptPolicy::class)]
class AiPrompt extends Model
{
    use Blameable;
    use HasDatetimes;

    #region CONSTRUCTOR

    /**
     * @param array $attributes
     *
     * @return void
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->fillable = [
            self::INSTRUCTIONS,
            self::PROMPT,
            self::TYPE,
        ];

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'public.ai_prompts';

    #region • COLUMNS

    /**
     * The name of the "created at" column.
     *
     * @var string
     */
    final public const CREATED_AT = 'created_at';

    /**
     * The name of the "id" column.
     *
     * @var string
     */
    final public const ID = 'id';

    /**
     * The name of the "instructions" column.
     *
     * @var string
     */
    final public const INSTRUCTIONS = 'instructions';

    /**
     * The name of the "prompt" column.
     *
     * @var string
     */
    final public const PROMPT = 'prompt';

    /**
     * The name of the "type" column.
     *
     * @var string
     */
    final public const TYPE = 'type';

    /**
     * The name of the "updated at" column.
     *
     * @var string
     */
    final public const UPDATED_AT = 'updated_at';

    #endregion

    #endregion
}
