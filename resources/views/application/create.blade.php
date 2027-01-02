@extends('layouts.main')

@section('content')
    <main class="py-5">
      <div class="container">
        <div class="row justify-content-md-center">
          <div class="col-md-8">
            <div class="card">
              <div class="card-header card-title">
                <strong>Add New Application</strong>
              </div>           
              <div class="card-body">
                <form action="{{ route('applications.store') }}" method="POST">
                  @csrf
                  @include('application._form')
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
@endsection