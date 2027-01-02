@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container">
        <div class="row justify-content-md-center">
          <div class="col-md-8">
            <div class="card">
              <div class="card-header card-title">
                <strong>Application Details</strong>
              </div>           
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Job Listing</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $application->jobListing->title }}</p>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Applied Date</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $application->applied_date }}</p>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Status</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $application->status }}</p>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="first_name" class="col-md-3 col-form-label">Notes</label>
                      <div class="col-md-9">
                        <p class="form-control-plaintext text-muted">{{ $application->notes }}</p>
                      </div>
                    </div>
                      <form id="form-delete" method="POST" style="display: none">
                          @csrf
                          @method('DELETE')
                      </form>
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