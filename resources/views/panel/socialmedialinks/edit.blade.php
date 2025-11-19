@extends('panel.layouts.master')
@section('title', 'Edit Link')

@section('content')

    <div class="pagetitle">
        <h1>Edit Link</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Edit Link</h5>
  
                <form action="{{ url('panel/social/update/'.$getSingle->id) }}" method="post">
                    @csrf
                  <div class="row mb-3">
                    <label for="inputText" class="col-sm-4 col-form-label">Link</label>
                    <div class="col-sm-12">
                      <input type="text" name="link" value="{{ $getSingle->link }}" class="form-control">
                      <div style="color: red">{{ $errors->first('link') }}</div>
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