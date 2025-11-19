@extends('panel.layouts.master')
@section('title', 'Edit User')

@section('content')

{{-- <div class="pagetitle contact-view d-flex justify-content-between align-items-center"> --}}
  <div class="col-lg-8 pagetitle contact-view d-flex justify-content-between">
  <h1 class="m-0">Edit User</h1>
  <a href="{{ url('panel/user') }}" class="btn btn-primary btn-sm">
      <i class="fa fa-backward"></i> Back
  </a>
</div>

    <section class="section">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Edit User</h5>
                
                <form action="" method="post">
                    @csrf
                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Name</label>
                    <div class="col-sm-12">
                      <input type="text" name="name" value="{{ $getSingle->name }}" class="form-control">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Email</label>
                    <div class="col-sm-12">
                      <input type="email" name="email" value="{{ $getSingle->email }}" readonly class="form-control">
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Password</label>
                    <div class="col-sm-12">
                      <input type="password" name="password" class="form-control">
                      <span>(Do you want to change password? please add. Otherwise leave it)</span>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Role</label>
                    <div class="col-sm-12">
                      <select name="role_id" class="form-control">
                        <option value="">--- Select ---</option>
                        @foreach ($getRole as $value)
                          <option {{ $getSingle->role_id == $value->id ? 'selected' : '' }} value="{{$value->id}}">{{ $value->name }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-sm-12" style="text-align: left">
                      <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    </div>
                  </div>
  
                </form>
  
              </div>
            </div>
  
          </div>
        </div>
    </section>
  


@endsection