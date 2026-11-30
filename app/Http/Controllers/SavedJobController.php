<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vacancy;

class SavedJobController extends Controller
{
    // Save a job
    public function store(Request $request, Vacancy $vacancy)
    {
        if ((int) $request->user()->role !== 2) {
            abort(403);
        }

        $request->user()->savedJobs()->syncWithoutDetaching([
            $vacancy->id
        ]);

        return back()->with('success', 'Job saved successfully!');
    }

    // Remove a saved job
    public function destroy(Request $request, Vacancy $vacancy)
    {
        if ((int) $request->user()->role !== 2) {
            abort(403);
        }

        $request->user()->savedJobs()->detach($vacancy->id);

        return back()->with('success', 'Job removed from saved jobs.');
    }
}
