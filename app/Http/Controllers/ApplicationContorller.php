<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\JobListing;

class ApplicationContorller extends Controller
{
    function index() {
        $application = Application::orderByDesc('applied_date')->get();
        return view('application.index', compact('application'));
    }

    function create() {
        $application = new Application();
        $jobListings = JobListing::orderBy('title')->pluck('title', 'id')->prepend('Select a job', '');
        return view('application.create', compact('application', 'jobListings'));
    }

    function show($id) {
        $application = Application::find($id);
        return view('application.show', compact('application'));
    }

    function store(Request $request) {
        $request->validate([
            'job_listing_id'=>'required|exists:job_listings,id',
            'applied_date'=>'required|date',
            'status'=>'required|in:Applied,Interview,Offer,Rejected',
            'notes'=>'nullable'
        ]);

        Application::create($request->all());
        return redirect()->route('application.index')->with('message', 'Application has been added successfully!');
    }

    function edit($id) {
        $application = Application::find($id);
        $jobListings = JobListing::orderBy('title')->pluck('title', 'id')->prepend('Select a job', '');
        return view('application.edit', compact('application', 'jobListings'));
    }

    function update($id, Request $request) {
        $request->validate([
            'job_listing_id'=>'required|exists:job_listings,id',
            'applied_date'=>'required|date',
            'status'=>'required|in:Applied,Interview,Offer,Rejected',
            'notes'=>'nullable'
        ]);

        $application = Application::find($id);
        $application->update($request->all());
        return redirect()->route('application.index')->with('message', 'Application has been updated successfully!');
    }

    function destroy($id) {
        $application = Application::findOrFail($id);
        $application->delete();
        return redirect()->route('application.index')->with('message', 'Application has been deleted successfully!');
    }
}
