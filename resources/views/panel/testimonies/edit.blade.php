@extends('panel.layouts.master')
@section('title', 'Edit Testimony')

@section('content')

    <div class="pagetitle">
        <h1>Edit Testimony</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Edit User</h5>
  
                <form method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Name</label>
                    <div class="col-sm-12">
                      <input type="text" name="name" value="{{ $getSingle->name }}" class="form-control">
                      <div style="color: red">{{ $errors->first('name') }}</div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Position</label>
                    <div class="col-sm-12">
                      <input type="text" name="position" value="{{  $getSingle->position }}" class="form-control">
                      <div style="color: red">{{ $errors->first('position') }}</div>
                    </div>
                  </div>

                  <div class="row mb-3">
                    <label for="inputText" class="col-form-label">Review</label>
                    <div class="col-sm-12">
                        <textarea name="review" rows="7" class="form-control">{{  $getSingle->review }}</textarea>
                        <div style="color: red">{{ $errors->first('review') }}</div>
                    </div>
                  </div>   

                  <div class="row mb-3">
                    <label for="inputText" class="col-form-label">Photo</label>
                    <div class="col-sm-12">
                        <input type="file" name="photo" class="form-control">
                        @if($getSingle->photo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$getSingle->photo) }}" width="100">
                            </div>
                        @endif
                        <div style="color: red">{{ $errors->first('photo') }}</div>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Status</label>
                    <div class="col-sm-12">
                        <select name="status" class="form-control">
                            <option value="1" {{ $getSingle->status == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $getSingle->status == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <div style="color: red">{{ $errors->first('status') }}</div>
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