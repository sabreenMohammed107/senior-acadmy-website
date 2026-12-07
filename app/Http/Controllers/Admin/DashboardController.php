<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Cohort;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $cards = collect(Registry::all())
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

        return view('admin.dashboard', compact('cards', 'cohorts'));
    }
}
