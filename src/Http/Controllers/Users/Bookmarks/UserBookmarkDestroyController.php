<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\Users\Bookmarks;

#region USE

use Illuminate\Http\RedirectResponse;
use Narsil\Base\Contracts\Requests\UserBookmarkDestroyRequest;
use Narsil\Base\Http\Controllers\RedirectController;
use Narsil\Base\Models\Users\UserBookmark;

#endregion

class UserBookmarkDestroyController extends RedirectController
{
    #region PUBLIC METHODS

    /**
     * @param UserBookmarkDestroyRequest $request
     * @param UserBookmark $userBookmark
     *
     * @return RedirectResponse
     */
    public function __invoke(UserBookmarkDestroyRequest $request, UserBookmark $userBookmark): RedirectResponse
    {
        $userBookmark->delete();

        return back();
    }

    #endregion
}
