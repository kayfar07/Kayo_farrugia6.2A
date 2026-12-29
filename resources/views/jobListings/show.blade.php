@extends('layouts.main')

@section('content')
    <main class="py-5">
                <form id="form-delete" method="POST" style="display: none">
                    @csrf
                    @method('DELETE')
                </form>
      <div class="container">
        <div class="row justify-content-md-center">
          <div class="col-md-8">
            <div class="card">
              <div class="card-header card-title">
                <strong>Company Details</strong>
              </div>           
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">company Name</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->company->name }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">category Type</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->category->Type }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">description</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->description  }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Title</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->title }}</p>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">location</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->location }}</p>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Employment Type</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->employment_type  }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-md-3 col-form-label">Closing Date</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->closing_date }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-md-3 col-form-label">Remote Employment</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $jobListing->is_remote ? 'Yes' : 'No'}}</p>
                      </div>
                    </div>
                    <hr>
                    <div class="form-group row mb-0">
                      <div class="col-md-9 offset-md-3">
                          <a href="{{ route('jobListings.edit', $jobListing->id) }}" class="btn btn-info">Edit</a>
                          <a href="{{ route('jobListings.destroy', $jobListing->id) }}" class="btn-delete btn btn-outline-danger">Delete</a>
                          <a href="{{ route('jobListings.index') }}" class="btn btn-outline-secondary">Cancel</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </main>
@endsection