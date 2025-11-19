@extends('panel.layouts.master')
@section('title', 'Settings')

@section('content')
    <div class="pagetitle">
        <h1>Settings</h1>
    </div>

    <section class="section">
        <div class="row">
            <!-- First Form Column -->
            <div class="col-lg-10">
              @include('message')
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Company Information</h5>
                        <form action="{{ isset($settings) ? route('setting.update', $settings->id) : route('setting.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @if(isset($settings))
                                @method('PUT')
                            @endif
                            
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Company Name</label>
                                <div class="col-sm-12">
                                  <input type="text" name="company_name" value="{{ old('company_name', $settings->company_name ?? '') }}" class="form-control">
                                    <div style="color: red">{{ $errors->first('company_name') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Company Address</label>
                                <div class="col-sm-12">
                                    <textarea name="address" cols="" rows="5" class="form-control">{{ old('address', $settings->address ?? '') }}</textarea>
                                    <div style="color: red">{{ $errors->first('address') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" name="email" value="{{ old('email', $settings->email ?? '') }}" class="form-control">
                                    <div style="color: red">{{ $errors->first('email') }}</div>
                                </div>
                            </div>        

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Phone Number</label>
                                <div class="col-sm-12">
                                    <input type="text" name="phone_number" value="{{ old('phone_number', $settings->phone_number ?? '') }}" class="form-control">
                                    <div style="color: red">{{ $errors->first('phone_number') }}</div>
                                </div>
                            </div>  

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Company Reg. No (CAC No.) (Optional)</label>
                                <div class="col-sm-12">
                                    <input type="text" name="cac_no" value="{{ old('cac_no', $settings->cac_no ?? '') }}" class="form-control">
                                </div>
                            </div>     
                            
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Logo</label>
                                <div class="col-sm-12">
                                    <input type="file" name="logo" id="logoInput" class="form-control" onchange="previewImage(event)">
                                    <div style="color: red">{{ $errors->first('logo') }}</div>
                                    <div id="imagePreview" class="mt-2" style="{{ isset($settings->logo) ? 'display: block;' : 'display: none;' }}">
                                        <img id="previewImage" src="{{ isset($settings->logo) ? asset('storage/'.$settings->logo) : '#' }}" alt="Logo Preview" style="max-width: 200px; max-height: 200px;" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-sm-12" style="text-align: right">
                                    @if(isset($settings))
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    @else
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            

        </div>
    </section>

@endsection

@push('scripts')
<script>

    //   Preview Image

    function previewImage(event) {
        const input = event.target;
        const previewContainer = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

</script>
@endpush