@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
                <div class="card-header card-title">
                  <div class="d-flex align-items-center">
                    <h2 class="mb-0">Job Listings</h2>
                    <div class="ml-auto">
                      <a href="{{ route('jobListings.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
                    </div>
                  </div>
                </div>
              <div class="card-body">
                @if($message = session('message'))
                  <div class="alert alert-success">{{ $message }}</div>
                @endif
                <form method="GET" action="{{ route('jobListings.index') }}" class="form-inline mb-3">
                    <input type="text" name="search" class="form-control mr-2" placeholder="Search by title" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary mr-2">Search</button>
                    <a href="{{ route('jobListings.index') }}" class="btn btn-secondary">Clear</a>
                </form>

                <div class="table-responsive">
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th scope="col">#</th>
                        <th scope="col">companyNum.</th>
                        <th scope="col">categoryNum.</th>
                        <th scope="col">title</th>
                        <th scope="col">Closing Date</th>
                        <th scope="col">Remote</th>
                        <th scope="col">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($jobListings as $index => $jobListings)
                        <tr>
                          <th scope="row">{{ $index + 1 }}</th>
                          <td>{{ $jobListings->company -> name }}</td>
                          <td>{{ $jobListings->category -> Type }}</td>
                          <td>{{ $jobListings->title }}</td>
                          <td>{{ $jobListings->closing_date }}</td>
                          <td>{{ $jobListings->is_remote ? 'Yes' : 'No' }}</td>
                          <td class="text-nowrap">
                            <a href="{{ route('jobListings.show', $jobListings->id) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('jobListings.edit', $jobListings->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('jobListings.destroy', $jobListings->id) }}" class="btn-delete btn btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
                          </td>
                        </tr>
                      @endforeach
                        <form id="form-delete" method="POST" style="display: none">
                            @csrf
                            @method('DELETE')
                        </form>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
@endsection