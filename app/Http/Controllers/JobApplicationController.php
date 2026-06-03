<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class JobApplicationController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Job $job)
    {
        Gate::authorize('apply', $job);

        return view('job-application.create', compact('job'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Job $job)
    {
        $data = $request->validate([
            'expected_salary' => ['required', 'min:1', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'],
        ]);

        $file = $data['cv'];
        $path = $file->store('cvs', 'local');

        $job->jobApplications()->create([
            'user_id' => $request->user()->id,
            'expected_salary' => $data['expected_salary'],
            'cv_path' => $path,
        ]);

        return redirect()->route('jobs.show', $job)->with('success', 'Your application has been submitted!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job, JobApplication $application)
    {
        $application->delete();

        return redirect()->back()->with('success', 'Job application cancelled successfully!');
    }

    public function edit(Job $job, JobApplication $application)
    {
        return view('job-application.edit', compact('job', 'application'));
    }
}
