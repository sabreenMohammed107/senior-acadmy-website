<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\GoogleAnalytics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The site's Google Analytics 4 numbers (visitors, sources, pages, leads), read through the Data API. */
class AnalyticsController extends Controller
{
    public function index(Request $request, GoogleAnalytics $ga): View
    {
        $days = (int) $request->query('days', 28);

        return view('admin.analytics', [
            'report' => $ga->report($days),
            'days' => in_array($days, GoogleAnalytics::PERIODS, true) ? $days : 28,
            'periods' => GoogleAnalytics::PERIODS,
            'propertyId' => $ga->propertyId(),
        ]);
    }

    public function refresh(GoogleAnalytics $ga): RedirectResponse
    {
        $ga->refresh();

        return back()->with('status', 'اتحدثت الأرقام من Google Analytics.');
    }
}
