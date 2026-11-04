<?php

declare(strict_types=1);

namespace Narsil\Base\Http\Controllers\TanStackTables;

#region USE

use Illuminate\Http\RedirectResponse;
use Narsil\Base\Contracts\Requests\TanStackTableDestroyRequest;
use Narsil\Base\Models\Users\TanStackTable;

#endregion

class TanStackTableDestroyController
{
    #region PUBLIC METHODS

    /**
     * @param TanStackTableDestroyRequest $request
     * @param TanStackTable $table
     *
     * @return RedirectResponse
     */
    public function __invoke(TanStackTableDestroyRequest $request, TanStackTable $table): RedirectResponse
    {
        $table->delete();

        return back();
    }

    #endregion
}
