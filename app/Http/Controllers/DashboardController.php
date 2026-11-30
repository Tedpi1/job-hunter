<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vacancy;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ((int) $request->user()->role !== 2) {
            abort(403, 'You are not authorized to access this page.');
        }

        $publishedJobs = Vacancy::with('company')
            ->where('is_active', true)
            ->whereNotNull('deadline')
            ->where('deadline', '>=', now());

        // Total available jobs
        $totalJobs = (clone $publishedJobs)->count();

        // Recently posted jobs
        $recentJobs = (clone $publishedJobs)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalJobs',
            'recentJobs'
        ));
    }
}
