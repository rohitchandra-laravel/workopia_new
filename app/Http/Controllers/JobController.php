<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = [
            "Software Developer",
            "Flutter Developer",
            "System Designer",
            "Cloud Engineer"
        ];
        return view('jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = 1;

        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            $filename = uniqid() . '_' . $file->getClientOriginalName();
            $data['company_logo'] = 'uploads/company-logos/' . $filename;
        }

        JobListing::create($data);

        if ($request->hasFile('company_logo')) {
            $request->file('company_logo')->move(
                public_path('uploads/company-logos'),
                $filename
            );
        }

        return redirect('home')->back()->with('success', 'Job created successfully');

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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function share()
    {
        return 'sharing file';

    }

    public function saved()
    {
        return 'saved file';
    }
}
