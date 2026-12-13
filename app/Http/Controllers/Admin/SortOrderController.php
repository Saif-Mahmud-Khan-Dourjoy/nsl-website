<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminResources;
use Illuminate\Http\RedirectResponse;

class SortOrderController extends Controller
{
    public function __invoke(string $type, int $id, string $direction): RedirectResponse
    {
        $model = AdminResources::find($type, $id);
        $moved = AdminResources::move($type, $model, $direction);

        return back()->with('status', $moved ? 'Order updated.' : 'Already at the '.($direction === 'up' ? 'top' : 'bottom').'.');
    }
}
