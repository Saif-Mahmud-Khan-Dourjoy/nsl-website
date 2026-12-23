<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TechSectionRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;

/** Saves the "Stack coverage" pill label and paragraph, edited at the top of the Technologies page. */
class TechSectionController extends Controller
{
    public function __invoke(TechSectionRequest $request): RedirectResponse
    {
        Setting::put([
            'tech.label' => $request->validated('section_label'),
            'tech.text' => $request->validated('section_text'),
        ]);

        return redirect()->route('admin.technologies.index')->with('status', 'Section text updated.');
    }
}
