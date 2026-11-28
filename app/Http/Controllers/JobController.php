<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vacancy;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Only job seekers (role = 2) can access this page.
        if ((int) $request->user()->role !== 2) {
            abort(403, 'You are not authorized to access this page.');
        }

        // Start with published and active vacancies.
        $query = Vacancy::with('company')
            ->where('is_active', true)
            ->whereNotNull('deadline')
            ->where('deadline', '<=', now());

        // Search by job title, company name, location or description.
        if ($request->filled('q')) {
            $search = trim($request->query('q'));

            $query->where(function ($q) use ($search) {
                $q->where('title', 'ILIKE', "%{$search}%")
                    ->orWhere('location', 'ILIKE', "%{$search}%")
                    ->orWhere('description', 'ILIKE', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'ILIKE', "%{$search}%");
                    });
            });
        }

        // Filter by location.
        if ($request->filled('location')) {
            $query->where('location', 'ILIKE', '%' . $request->location . '%');
        }

        // Filter by employment type.
        if ($request->filled('type')) {
            $query->where('employment_type', $request->type);
        }

        // Filter by experience level.
        if ($request->filled('level')) {
            $query->where('experience_level', $request->level);
        }

        // Retrieve vacancies with pagination.
        $jobs = $query->latest()->paginate(10)->withQueryString();

        return view('pages.jobs', [
            'jobs' => $jobs,
            'search' => $request->query('q', ''),
            'location' => $request->query('location', ''),
            'type' => $request->query('type', ''),
            'level' => $request->query('level', ''),
        ]);
    }
}
