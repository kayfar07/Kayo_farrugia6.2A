<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\Company;
use App\Models\Category;

class JobListController extends Controller
{
    // Return the job listings index view
    function index() {
        $query = JobListing::with('company', 'category');
        if (request()->filled('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }
        $jobListings = $query->get();
        return view('jobListings.index', compact('jobListings'));
    }

    // Return the job listings create view
    function create() {
        $jobListing = new JobListing();
        $companies = Company::orderBy('name')->pluck('name', 'id')->prepend('Select a company', '');
        $categories = Category::orderBy('Type')->pluck('Type', 'id')->prepend('Select a category', '');
        return view('jobListings.create', compact('jobListing', 'companies', 'categories'));
    }

    function show($id) {
        $jobListing = JobListing::find($id);
        return view('jobListings.show', compact('jobListing'));
    }

    function store(Request $request) {
        $data = $request->validate([
            'company_id'=>'required|exists:companies,id',
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|max:255',
            'description'=>'required',
            'location'=>'required|max:255',
            'employment_type'=>'required|max:255',
            'closing_date'=>'required|date',
            'is_remote'=>'sometimes|boolean'
        ]);
        JobListing::create($data);
        return redirect()->route('jobListings.index')->with('message', 'Job listing has been added successfully!');
    }

    function edit($id) {
        $jobListing = JobListing::find($id);
        $companies = Company::orderBy('name')->pluck('name', 'id')->prepend('Select a company', '');
        $categories = Category::orderBy('Type')->pluck('Type', 'id')->prepend('Select a category', '');
        return view('jobListings.edit', compact('jobListing', 'companies', 'categories'));
    }

    function update($id, Request $request) {
        $request->validate([
            'company_id'=>'required|exists:companies,id',
            'category_id'=>'required|exists:categories,id',
            'title'=>'required|max:255',
            'description'=>'required',
            'location'=>'required|max:255',
            'employment_type'=>'required|max:255',
            'closing_date'=>'required|date'
        ]);

        $data = $request->all();
        $data['is_remote'] = $request->boolean('is_remote');

        $jobListing = JobListing::find($id);
        $jobListing->update($data);
        return redirect()->route('jobListings.index')->with('message', 'Job listing has been updated successfully!');
    }

    function destroy($id) {
        $jobListing = JobListing::find($id);
        $jobListing->delete();
        return redirect()->route('jobListings.index')->with('message', 'Job listing has been deleted successfully!');
    }
}

