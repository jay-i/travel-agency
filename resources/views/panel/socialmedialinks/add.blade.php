@extends('panel.layouts.master')
@section('title', 'Social Media Links')

@section('content')
    <div class="pagetitle">
        <h1>Social Media Links</h1>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-10">
              @include('message')
              <div class="card">
                  <div class="card-body">
                      <h5 class="card-title">Social Media</h5>
                      <form action="" method="post">
                      {{-- <form action="{{ route('social.store') }}" method="post"> --}}
                          @csrf
                          <div id="socialMediaContainer">
                              <div class="row mb-3 social-media-input">
                                  <label for="inputText" class="col-form-label">Social Media Handle(s)</label>
                                  <div class="col-sm-12">
                                      <input type="text" name="link" value="{{ old('link') }}" class="form-control">
                                      <div style="color: red">{{ $errors->first('link') }}</div>
                                  </div>
                              </div>
                          </div>
  
                          <div class="row">
                              <div class="col-sm-12 text-end">
                                  <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>
            </div>


            <section class="section">
                <div class="row">
                  <div class="col-lg-10">

                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                          <h5 class="card-title">Social Media Lists</h5>
                          {{-- <a href="{{ url('panel/user/add') }}" class="btn btn-primary btn-sm">Add</a> --}}
                        </div>
                        <table class="table datatable">
                          <thead>
                            <tr>
                              <th>#</th>
                              <th>Name</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php $i = 1; ?>
        
                            @foreach ($socialmedias as $value)
                              <tr>
                                <td>{{$i++}}</td>
                                <td>{{ $value->link }}</td>
                                <td>
                                  <a href="{{ url('panel/social/edit/' .$value->id) }}" class="btn btn-primary btn-sm">Edit</a>

                                  <button class="btn btn-danger btn-sm delete-btn" 
                                    data-id="{{ $value->id }}" 
                                    data-type="{{ $value->link }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal">
                                    Delete
                                  </button>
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



        </div>
    </section>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete <span id="link"></span>?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <a href="#" class="btn btn-danger" id="confirmDelete">Delete</a>
          </div>
        </div>
      </div>
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function () {
          const deleteModal = document.getElementById('deleteModal');
          const deleteButtons = document.querySelectorAll(".delete-btn");
          const confirmDelete = document.getElementById("confirmDelete");
          const socialSpan = document.getElementById("link");

          deleteButtons.forEach(button => {
              button.addEventListener("click", function () {
                  const socialId = this.getAttribute("data-id");
                  const link = this.getAttribute("data-type");
                  
                  // Update the modal content
                  socialSpan.textContent = link;
                  
                  // Set the delete URL
                  confirmDelete.href = `{{ url('panel/social/delete/') }}/${socialId}`;
              });
          });
      });
    </script>
@endsection

{{-- @push('scripts')
<script>



document.addEventListener('DOMContentLoaded', function() {
  // Set up delete button click handlers
  document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function() {
      const id = this.getAttribute('data-id');
      const form = document.getElementById('deleteForm');
      
      // Set the form action with the proper route
      form.action = `/panel/social/delete/${id}`;
      
      // For debugging - verify in console
      console.log('Form action set to:', form.action);
    });
  });

  // Optional: Handle form submission via fetch for better error handling
  const deleteForm = document.getElementById('deleteForm');
  if (deleteForm) {
    deleteForm.addEventListener('submit', async function(e) {
      e.preventDefault();
      
      try {
        const response = await fetch(this.action, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
          }
        });
        
        if (response.ok) {
          window.location.reload(); // Refresh on success
        } else {
          alert('Error deleting item');
        }
      } catch (error) {
        console.error('Delete error:', error);
        alert('Request failed');
      }
    });
  }
});


</script>
@endpush --}}