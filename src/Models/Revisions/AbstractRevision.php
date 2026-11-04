<?php

declare(strict_types=1);

namespace Narsil\Base\Models\Revisions;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Traits\AuditLoggable;
use Narsil\Base\Traits\Blameable;
use Narsil\Base\Traits\HasUuidPrimaryKey;

#endregion

abstract class AbstractRevision extends Model
{
    use AuditLoggable;
    use Blameable;
    use HasUuidPrimaryKey;

    #region CONSTANTS

    #region • COLUMNS

    /**
     * The name of the "revision" column.
     *
     * @var string
     */
    final public const REVISION = 'revision';

    #endregion

    #endregion

    #region PUBLIC METHODS

    /**
     * @return static
     */
    abstract public function snapshot(): static;

    #endregion
}
