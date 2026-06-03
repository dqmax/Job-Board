<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobRequest;
use App\Models\Employer;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(JobRequest $request)
    {
        $data = $request->validated() + [
            'title' => '',
            'from' => 0,
            'to' => 0,
            'experience' => '',
            'category' => '',
        ];

        $filters = array_filter(
            $request->only(['title', 'from', 'to', 'experience', 'category']),
            fn ($value) => $value !== null && $value !== ''
        );

        if ($request->query() !== $filters) {
            return redirect()->route('jobs.index', $filters);
        }

        $jobs = Job::query()
            ->title($data['title'])
            ->salaryRange($data['from'], $data['to'])
            ->experience($data['experience'])
            ->category($data['category'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('jobs.index', compact('jobs'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job, Employer $employer)
    {
        return view('jobs.show', compact('job'));
    }
}
