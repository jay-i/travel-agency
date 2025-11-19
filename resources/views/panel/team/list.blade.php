@extends('panel.layouts.master')
@section('title', 'Team Member')

@section('content')
    <div class="pagetitle">
      <h1>Team Member</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            @include('message')
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Team Members Lists</h5>
                  <a href="{{ url('panel/team/add') }}" class="btn btn-primary btn-sm">Add</a>
                </div>
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Position</th>
                      <th>Photo</th>
                      <th>Staus</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                  @foreach ($getTeam as $value)
                    <tr>
                      <td>{{$i++}}</td>
                      <td>{{ $value->name }}</td>
                      <td>{{ $value->position }}</td>
                      <td>
                        @if($value->photo)
                          <img src="{{ asset('storage/'.$value->photo) }}" alt="service photo" style="max-width: 100px; height: 70px;">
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
                        <a href="{{ url('panel/team/edit/' .$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm delete-btn" 
                                data-id="{{ $value->id }}" 
                                data-type="{{ $value->name }}"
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
            Are you sure you want to delete <span id="name"></span>?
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
          const nameSpan = document.getElementById("name");

          deleteButtons.forEach(button => {
              button.addEventListener("click", function () {
                  const teamId = this.getAttribute("data-id");
                  const name = this.getAttribute("data-type");
                  
                  // Update the modal content
                  nameSpan.textContent = name;
                  
                  // Set the delete URL
                  confirmDelete.href = `{{ url('panel/team/delete/') }}/${teamId}`;
              });
          });
      });
    </script>
@endsection