<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MyJobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('my-job-applications.index',
            ['applications' => auth()->user()->jobApplications()
                ->with(['job' => fn ($query) => $query->withCount('jobApplications')
                ->withAvg('jobApplications', 'expected_salary'),
                    'job.employer'
                ])
                ->latest()->get()]);
    }
}
