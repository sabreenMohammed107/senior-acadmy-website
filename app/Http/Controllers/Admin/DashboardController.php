<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Cohort;
use App\Models\FormSubmission;
use App\Models\NewsletterSubscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $cards = collect(Registry::all())
            ->filter(fn ($resource) => $resource::$inNav) // a course's parts are counted on the course's page
            ->map(fn ($resource) => [
                'resource' => $resource,
                'count' => $resource::$model::count(),
            ])
            ->values();

        $cohorts = Cohort::with('course')
            ->where('is_active', true)
            ->orderByRaw('start_date is null')
            ->orderBy('start_date')
            ->get();

        $latest = FormSubmission::with('course')->latest()->limit(6)->get();
        $newCount = FormSubmission::where('status', 'new')->count();
        $subscribers = NewsletterSubscriber::active()->count();

        return view('admin.dashboard', compact('cards', 'cohorts', 'latest', 'newCount', 'subscribers'));
    }
}
