@extends('panel.layouts.master')
@section('title', 'Add User')

@section('content')

    <div class="pagetitle">
        <h1>Add User</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Add New User</h5>
  
                <form action="" method="post">
                    @csrf
                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Name</label>
                    <div class="col-sm-12">
                      <input type="text" name="name" value="{{ old('name') }}" class="form-control">
                      <div style="color: red">{{ $errors->first('name') }}</div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Email</label>
                    <div class="col-sm-12">
                      <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                      <div style="color: red">{{ $errors->first('email') }}</div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Password</label>
                    <div class="col-sm-12">
                      <input type="password" name="password" class="form-control" required>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Role</label>
                    <div class="col-sm-12">
                      <select name="role_id" class="form-control" required>
                        <option value="">--- Select ---</option>
                        @foreach ($getRole as $value)
                          <option {{ old('role_id') == $value->id ? 'selected' : '' }} value="{{$value->id}}">{{ $value->name }}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <div class="col-sm-12" style="text-align: left">
                      <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                  </div>
  
                </form>
  
              </div>
            </div>
  
          </div>
        </div>
    </section>
  


@endsection