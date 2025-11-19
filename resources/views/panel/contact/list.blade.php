@extends('panel.layouts.master')
@section('title', 'Contact Us Messages')

@section('content')
    <div class="pagetitle">
      <h1>Contacts</h1>
    </div>

    <section class="section">
        <div class="row">
          <div class="col-lg-12">
            @include('message')
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="card-title">Messages From Contact US</h5>
                </div>
                <table class="table datatable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      {{-- <th>Email</th> --}}
                      <th>Subject</th>
                      {{-- <th>Phone</th> --}}
                      {{-- <th>Message</th> --}}
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $i = 1; ?>
                  @foreach ($getContact as $value)
                    <tr>
                      <td>{{$i++}}</td>
                      <td>{{ $value->name }}</td>
                      {{-- <td>{{ $value->email }}</td> --}}
                      <td>{{ $value->subject }}</td>
                      {{-- <td>{{ $value->phone }}</td> --}}
                      {{-- <td>{{ $value->message }}</td> --}}
                      <td>
                        <a href="{{ url('panel/contact/single/' .$value->id) }}" class="btn btn-primary btn-sm">View</a>
                        <button class="btn btn-danger btn-sm delete-btn" 
                                data-id="{{ $value->id }}" 
                                data-type="{{ $value->subject }}"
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
            Are you sure you want to delete <span id="subject"></span>?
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
          const subjectSpan = document.getElementById("subject");

          deleteButtons.forEach(button => {
              button.addEventListener("click", function () {
                  const contactId = this.getAttribute("data-id");
                  const subject = this.getAttribute("data-type");
                  
                  // Update the modal content
                  subjectSpan.textContent = subject;
                  
                  // Set the delete URL
                  confirmDelete.href = `{{ url('panel/contact/delete/') }}/${contactId}`;
              });
          });
      });
    </script>
@endsection