@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
                <div class="card-header card-title">
                  <div class="d-flex align-items-center">
                    <h2 class="mb-0">Applications</h2>
                    <div class="ml-auto">
                      <a href="{{ route('application.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                  </div>
                </div>
              <div class="card-body">
                @if($message = session('message'))
                  <div class="alert alert-success">{{ $message }}</div>
                @endif

                <div class="table-responsive">
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">Job Listing</th>
                        <th scope="col">Applied Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Notes</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($application as $index => $application)
                        <tr>
                          <th scope="row">{{ $index + 1 }}</th>
                          <td>{{ $application->jobListing->title }}</td>
                          <td>{{ $application->applied_date }}</td>
                          <td>{{ $application->status }}</td>
                          <td>{{ $application->notes }}</td>
                          <td class="text-nowrap">
                            <a href="{{ route('application.show', $application->id) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('application.edit', $application->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('application.destroy', $application->id) }}" class="btn-delete btn btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
                          </td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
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
    </main>
@endsection