<?php

declare(strict_types=1);

namespace Narsil\Base\Services;

#region USE

use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;
use Narsil\Base\Models\Revisions\AbstractRevision;

#endregion

final class RevisionService
{
    #region PUBLIC METHODS

    /**
     * @param HasMany $revisions
     * @param array $protectedIds
     * @param int $keep
     *
     * @return void
     */
    public function prune(HasMany $revisions, array $protectedIds = [], int $keep = 10): void
    {
        if ($keep < 1)
        {
            throw new InvalidArgumentException('At least one revision must be retained.');
        }

        $owner = $revisions->getParent();

        $owner->getConnection()->transaction(function () use ($owner, $revisions, $protectedIds, $keep): void
        {
            $owner->newQueryWithoutRelationships()
                ->lockForUpdate()->findOrFail($owner->getKey());

            $old = (clone $revisions)
                ->where(AbstractRevision::REVISION, '>', 0)
                ->reorder(AbstractRevision::REVISION, 'desc')
                ->skip($keep)
                ->take(PHP_INT_MAX)
                ->get();

            foreach ($old as $revision)
            {
                if (!in_array($revision->getKey(), $protectedIds, true))
                {
                    $revision->delete();
                }
            }
        });
    }

    /**
     * @param HasMany $revisions
     * @param string $revisionId
     *
     * @return AbstractRevision
     */
    public function restore(HasMany $revisions, string $revisionId): AbstractRevision
    {
        $owner = $revisions->getParent();

        return $owner->getConnection()->transaction(function () use ($owner, $revisions, $revisionId): AbstractRevision
        {
            $owner->newQueryWithoutRelationships()
                ->lockForUpdate()
                ->findOrFail($owner->getKey());

            $source = (clone $revisions)
                ->where(AbstractRevision::REVISION, '>', 0)
                ->findOrFail($revisionId);

            return $this->save($revisions, $source->snapshot());
        });
    }

    /**
     * @param HasMany $revisions
     * @param AbstractRevision $revision
     *
     * @return AbstractRevision
     */
    public function save(HasMany $revisions, AbstractRevision $revision): AbstractRevision
    {
        $owner = $revisions->getParent();

        return $owner->getConnection()->transaction(function () use ($owner, $revisions, $revision): AbstractRevision
        {
            $owner->newQueryWithoutRelationships()
                ->lockForUpdate()->findOrFail($owner->getKey());

            if ($revision->exists && $revision->getOriginal(AbstractRevision::REVISION) > 0)
            {
                throw new InvalidArgumentException('A saved revision must be copied before saving changes.');
            }

            $number = (clone $revisions)
                ->where(AbstractRevision::REVISION, '>', 0)
                ->max(AbstractRevision::REVISION) ?? 0;

            $revision->{AbstractRevision::REVISION} = $number + 1;

            $revisions->save($revision);

            return $revision->refresh();
        });
    }

    #endregion
}
