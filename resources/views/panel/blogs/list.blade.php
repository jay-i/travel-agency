@extends('panel.layouts.master')
@section('title', 'Blogs') 
@section('content')
    <div class="pagetitle">
      <h1>Blogs</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            @include('message')
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Services Lists</h5>
                  <a href="{{ url('panel/blog/add') }}" class="btn btn-primary btn-sm">Add</a>
                </div>
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Title</th>
                      <th>Posted By</th>
                      <th>Content</th>
                      <th>Photo</th>
                      <th>Staus</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                  @foreach ($getBlog as $value)
                    <tr>
                      <td>{{$i++}}</td>
                      <td>{{ $value->title }}</td>
                      <td>{{ $value->user->name ?? 'Unknown' }}</td>
                      <td>{{ Str::limit($value->content, 50) }}</td>
                      <td>
                        @if($value->photo)
                          <img src="{{ asset('storage/'.$value->photo) }}" alt="blog photo" style="max-width: 100px; height: auto;">
                        @else
                          No Image
                        @endif
                      </td>
                      <td>
                        @if($value->status == 1)
                          Active
                        @else
                          Inactive
                        @endif
                      </td>
                      <td>
                        <a href="{{ url('panel/blog/edit/' .$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm delete-btn" 
                                data-id="{{ $value->id }}" 
                                data-type="{{ $value->title }}"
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

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete <span id="title"></span>?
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
          const titleSpan = document.getElementById("title");

          deleteButtons.forEach(button => {
              button.addEventListener("click", function () {
                  const blogId = this.getAttribute("data-id");
                  const title = this.getAttribute("data-type");
                  
                  // Update the modal content
                  titleSpan.textContent = title;
                  
                  // Set the delete URL
                  confirmDelete.href = `{{ url('panel/blog/delete/') }}/${blogId}`;
              });
          });
      });
    </script>
@endsection