<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TestimonialController extends Controller
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::ordered()->paginate(config('admin.per_page')),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['is_active' => true])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);
        $data['photo'] = $request->hasFile('photo')
            ? ImageStore::store($request->file('photo'), 'testimonials', 1400, null, 80, $data['person_name'])
            : null;

        $testimonial = Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('status', "Testimonial from {$testimonial->person_name} created.");
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ($request->hasFile('photo')) {
            $data['photo'] = ImageStore::store($request->file('photo'), 'testimonials', 1400, null, 80, $data['person_name']);
        } elseif ($request->boolean('remove_photo')) {
            $data['photo'] = null;
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('status', "Testimonial from {$testimonial->person_name} updated.");
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', "Testimonial from {$testimonial->person_name} deleted.");
    }
}
