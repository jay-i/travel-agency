@extends('panel.layouts.master')
@section('title', 'Users')

@section('content')

    <div class="pagetitle">
      <h1>Users</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            @include('message')
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Users Lists</h5>
                  <a href="{{ url('panel/user/add') }}" class="btn btn-primary btn-sm">Add</a>
                </div>
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Role</th>
                      <th>Date Added</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>

                    @foreach ($getUser as $value)
                      <tr>
                        <td>{{$i++}}</td>
                        <td>{{ $value->name }}</td>
                        <td>{{ $value->email }}</td>
                        <td>{{ $value->role_name }}</td>
                        <td>{{ $value->created_at }}</td>
                        <td>
                          <a href="{{ url('panel/user/edit/' .$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                          <a href="{{ url('panel/user/delete/' .$value->id) }}" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                      </tr>
                    @endforeach
                    
                  </tbody>
                </table>
  
              </div>
            </div>
  
          </div>
        </div>
      </section>

@endsection