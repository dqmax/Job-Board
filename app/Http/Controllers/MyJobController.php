<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class MyJobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('my-jobs.index',
            [
                'jobs' => auth()->user()->employer->jobs()
                    ->withTrashed()
                    ->with('employer', 'jobApplications', 'jobApplications.user')->latest()->get(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('my-jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string'],
            'salary' => ['required', 'numeric'],
            'experience' => ['required', 'string'],
            'category' => ['required', 'string'],
        ]);

        auth()->user()->employer->jobs()->create($data);

        return redirect()->route('my-jobs.index')->with('success', 'Job created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $myJob)
    {
        return view('my-jobs.edit', ['job' => $myJob]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $myJob)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string'],
            'salary' => ['required', 'numeric'],
            'experience' => ['required', 'string'],
            'category' => ['required', 'string'],
        ]);

        $myJob->update($data);

        return redirect()->route('my-jobs.index')->with('success', 'Job edited successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $myJob)
    {
        $myJob->jobApplications()->delete();
        $myJob->delete();

        return redirect()->back()->with('success', 'Job  deleted successfully!');
    }
}
