@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
                <div class="card-header card-title">
                  <div class="d-flex align-items-center">
                    <h2 class="mb-0">Companies</h2>
                    <div class="ml-auto">
                      <a href="{{ route('companies.create') }}" class="btn btn-success"><i class="fa fa-plus-circle"></i> Add New</a>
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
                        <th scope="col">Name</th>
                        <th scope="col">City</th>
                        <th scope="col">Email</th>
                        <th scope="col">Website</th>
                        <th scope="col">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach ($companies as $index => $company)
                        <tr>
                          <th scope="row">{{ $index + 1 }}</th>
                          <td>{{ $company->name }}</td>
                          <td>{{ $company->city }}</td>
                          <td>{{ $company->email }}</td>
                          <td>{{ $company->website }}</td>
                          <td class="text-nowrap">
                            <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-circle btn-outline-info" title="Show"><i class="fa fa-eye"></i></a>
                            <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-circle btn-outline-secondary" title="Edit"><i class="fa fa-edit"></i></a>
                            <a href="{{ route('companies.destroy', $company->id) }}" class="btn-delete btn btn-sm btn-circle btn-outline-danger" title="Delete"><i class="fa fa-times"></i></a>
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