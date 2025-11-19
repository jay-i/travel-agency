@extends('panel.layouts.master')
@section('title', 'Roles')

@section('content')
    <div class="pagetitle">
      <h1>Roles</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            @include('message')
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Role Lists</h5>
                  @if (!empty($permissionAdd))
                    <a href="{{ url('panel/role/add') }}" class="btn btn-primary btn-sm">Add</a>
                  @endif
                </div>
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Date Added</th>
                      @if (!empty($permissionRoleEdit) || !empty($permissionRoleDelete))
                        <th>Action</th>
                      @endif
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>

                    @foreach ($getRole as $value)
                      <tr>
                        <td>{{$i++}}</td>
                        <td>{{ $value->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($value->created_at)->format('jS F, Y') }}</td>
                        <td>
                          @if (!empty($permissionRoleEdit))
                            <a href="{{ url('panel/role/edit/' .$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                          @endif

                          @if (!empty($permissionRoleDelete))
                            <button class="btn btn-danger btn-sm delete-btn" 
                                    data-id="{{ $value->id }}" 
                                    data-name="{{ $value->name }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteModal">
                              Delete
                            </button>
                          @endif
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
            Are you sure you want to delete <span id="roleName"></span>?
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
          const roleNameSpan = document.getElementById("roleName");

          deleteButtons.forEach(button => {
              button.addEventListener("click", function () {
                  const roleId = this.getAttribute("data-id");
                  const roleName = this.getAttribute("data-name");
                  
                  // Update the modal content with the role name
                  roleNameSpan.textContent = roleName;
                  
                  // Set the delete URL
                  confirmDelete.href = `{{ url('panel/role/delete/') }}/${roleId}`;
              });
          });
      });
    </script>
@endsection