<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TechnologyRequest;
use App\Models\Setting;
use App\Models\Technology;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TechnologyController extends Controller
{
    // Icons render at most 42px; raster icons are stored at 3x.
    private const ICON_MAX = 128;

    public function index(): View
    {
        return view('admin.technologies.index', [
            'technologies' => Technology::ordered()->withCount('phases')->paginate(config('admin.per_page')),
            'section' => [
                'label' => Setting::lookup('tech.label', config('home.tech.label')),
                'text' => Setting::lookup('tech.text', config('home.tech.text')),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.technologies.form', ['technology' => new Technology(['is_active' => true, 'row' => 1])]);
    }

    public function store(TechnologyRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('icon');
        $data['icon'] = ImageStore::store($request->file('icon'), 'technologies', self::ICON_MAX, self::ICON_MAX, 90, $data['name']);

        $technology = Technology::create($data);

        return redirect()->route('admin.technologies.index')->with('status', "Technology “{$technology->name}” created.");
    }

    public function edit(Technology $technology): View
    {
        return view('admin.technologies.form', ['technology' => $technology]);
    }

    public function update(TechnologyRequest $request, Technology $technology): RedirectResponse
    {
        $data = $request->safe()->except('icon');
        if ($request->hasFile('icon')) {
            $data['icon'] = ImageStore::store($request->file('icon'), 'technologies', self::ICON_MAX, self::ICON_MAX, 90, $data['name']);
        }

        $technology->update($data);

        return redirect()->route('admin.technologies.index')->with('status', "Technology “{$technology->name}” updated.");
    }

    public function destroy(Technology $technology): RedirectResponse
    {
        $technology->delete(); // also leaves every phase card it was on

        return redirect()->route('admin.technologies.index')->with('status', "Technology “{$technology->name}” deleted.");
    }
}
