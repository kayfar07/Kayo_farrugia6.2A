<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    function index() {
        $companies = Company::orderBy('name')->get();
        return view('companies.index', compact('companies'));
    }
    function create() {
        $company = new Company();
        return view('companies.create', compact('company'));
    }

    function show($id) {
        $company = Company::find($id);
        return view('companies.show', compact('company'));
    }

    function store(Request $request) {
        $request->validate([
            'name'=>'required|max:255',
            'description'=>'required|max:1000',
            'address'=>'nullable|max:255',
            'city'=>'nullable|max:255',
            'country'=>'nullable|max:255',
            'email'=>'required|email|max:255',
            'phone'=>'nullable|max:255',
            'website'=>'nullable|url|max:255'
        ]);
        // dd($request->all());
        Company::create($request->all());
        return redirect()->route('companies.index')->with('message', 'Company has been added successfully!');
    }

    function edit($id) {
        $company = Company::find($id);
        return view('companies.edit', compact('company'));
    }

    function update($id, Request $request) {
        $request->validate([
         'name'=>'required|max:255',
            'description'=>'required|max:1000',
            'address'=>'nullable|max:255',
            'city'=>'nullable|max:255',
            'country'=>'nullable|max:255',
            'email'=>'required|email|max:255',
            'phone'=>'nullable|max:255',
            'website'=>'nullable|url|max:255'
        ]);

        $company = Company::find($id);
        $company->update($request->all());
        return redirect()->route('companies.index')->with('message', 'Company has been updated successfully!');
    }

    function destroy($id) {
        $company = Company::find($id);
        $company->delete();
        return redirect()->route('companies.index')->with('message', 'Company has been deleted successfully!');
    }
}
