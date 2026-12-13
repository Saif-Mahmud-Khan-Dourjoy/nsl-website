<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\Testimonial;
use App\Support\AdminResources;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = collect(AdminResources::TYPES)->map(fn ($meta, $type) => [
            'type' => $type,
            'label' => $meta['label'],
            'icon' => $meta['icon'],
            'total' => $meta['model']::count(),
            'active' => $meta['model']::active()->count(),
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'placeholderTestimonials' => Testimonial::where('is_placeholder', true)->count(),
            'submissionsThisWeek' => ContactSubmission::where('created_at', '>=', now()->subDays(7))->count(),
            'submissionsTotal' => ContactSubmission::count(),
        ]);
    }
}
