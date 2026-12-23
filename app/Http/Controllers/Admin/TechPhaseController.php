<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TechPhaseRequest;
use App\Models\Technology;
use App\Models\TechPhase;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class TechPhaseController extends Controller
{
    public function index(): View
    {
        return view('admin.tech-phases.index', [
            'phases' => TechPhase::ordered()->with('technologies:id,name,icon')->paginate(config('admin.per_page')),
        ]);
    }

    public function create(): View
    {
        return $this->form(new TechPhase(['is_active' => true, 'produces' => []]));
    }

    public function store(TechPhaseRequest $request): RedirectResponse
    {
        $phase = DB::transaction(function () use ($request) {
            $phase = TechPhase::create($request->safe()->only(['title', 'produces', 'is_active']));
            $phase->technologies()->sync($request->validated('technologies', []));

            return $phase;
        });

        return redirect()->route('admin.tech-phases.index')->with('status', "Phase “{$phase->title}” created.");
    }

    public function edit(TechPhase $techPhase): View
    {
        return $this->form($techPhase);
    }

    public function update(TechPhaseRequest $request, TechPhase $techPhase): RedirectResponse
    {
        DB::transaction(function () use ($request, $techPhase) {
            $techPhase->update($request->safe()->only(['title', 'produces', 'is_active']));
            $techPhase->technologies()->sync($request->validated('technologies', []));
        });

        return redirect()->route('admin.tech-phases.index')->with('status', "Phase “{$techPhase->title}” updated.");
    }

    public function destroy(TechPhase $techPhase): RedirectResponse
    {
        $techPhase->delete();

        return redirect()->route('admin.tech-phases.index')->with('status', "Phase “{$techPhase->title}” deleted.");
    }

    private function form(TechPhase $phase): View
    {
        return view('admin.tech-phases.form', [
            'phase' => $phase,
            'technologies' => Technology::ordered()->get(['id', 'name', 'icon', 'is_active']),
            'selected' => old('technologies', $phase->exists ? $phase->technologies->pluck('id')->all() : []),
        ]);
    }
}
