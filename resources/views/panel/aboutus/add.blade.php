@extends('panel.layouts.master')
@section('title', 'About Us')

@section('content')
    <div class="pagetitle">
        <h1>About Us</h1>
    </div>

    <section class="section">
        <div class="row">
            <!-- First Form Column -->
            <div class="col-lg-10">
              @include('message')
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">About Us Information</h5>
                        <form action="{{ isset($abouts) ? route('aboutus.update', $abouts->id) : route('aboutus.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @if(isset($abouts))
                                @method('PUT')
                            @endif
                            
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Title</label>
                                <div class="col-sm-12">
                                    <input type="text" name="title" value="{{ old('title', $abouts->title ?? '') }}" class="form-control">
                                    <div style="color: red">{{ $errors->first('title') }}</div>
                                </div>
                            </div>   

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Description | Content</label>
                                <div class="col-sm-12">
                                    <textarea name="description" rows="7" class="form-control">{{ old('description', $abouts->description ?? '') }}</textarea>
                                    <div style="color: red">{{ $errors->first('description') }}</div>
                                </div>
                            </div>        
                            
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Vision</label>
                                <div class="col-sm-12">
                                    <textarea name="vision" rows="5" class="form-control">{{ old('vision', $abouts->vision ?? '') }}</textarea>
                                    <div style="color: red">{{ $errors->first('vision') }}</div>
                                </div>
                            </div>  
    
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Mission</label>
                                <div class="col-sm-12">
                                    <textarea name="mission" rows="5" class="form-control">{{ old('mission', $abouts->mission ?? '') }}</textarea>
                                    <div style="color: red">{{ $errors->first('mission') }}</div>
                                </div>
                            </div>     

                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Why Choose Us</label>
                                <div class="col-sm-12">
                                    <textarea name="whychooseus" rows="7" class="form-control">{{ old('whychooseus', $abouts->whychooseus ?? '') }}</textarea>
                                    <div style="color: red">{{ $errors->first('whychooseus') }}</div>
                                </div>
                            </div>     
                            
                            <div class="row mb-3">
                                <label for="inputText" class="col-form-label">Photo</label>
                                <div class="col-sm-12">
                                    <input type="file" name="photo" id="logoInput" class="form-control" onchange="previewImage(event)">
                                    <div style="color: red">{{ $errors->first('photo') }}</div>
                                    <div id="imagePreview" class="mt-2" style="{{ isset($abouts->photo) ? 'display: block;' : 'display: none;' }}">
                                        <img id="previewImage" src="{{ isset($abouts->photo) ? asset('storage/'.$abouts->photo) : '#' }}" alt="Photo Preview" style="max-width: 200px; max-height: 200px;" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-sm-12" style="text-align: right">
                                    @if(isset($abouts))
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

    //   Preview Photo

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