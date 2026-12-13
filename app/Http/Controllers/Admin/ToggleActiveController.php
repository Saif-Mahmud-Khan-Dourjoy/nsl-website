<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminResources;
use Illuminate\Http\RedirectResponse;

class ToggleActiveController extends Controller
{
    public function __invoke(string $type, int $id): RedirectResponse
    {
        $model = AdminResources::find($type, $id);
        $model->update(['is_active' => ! $model->is_active]);

        $title = AdminResources::titleOf($type, $model);

        return back()->with('status', $model->is_active ? "“{$title}” is now visible on the site." : "“{$title}” is now hidden from the site.");
    }
}
