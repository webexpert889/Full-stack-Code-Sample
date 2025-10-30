@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6 mb-6">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                    <span class="text-heading">Gym Owner</span>
                    <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">21,459</h4>
                    <!-- <p class="text-success mb-0">(+29%)</p> -->
                    </div>
                    <small class="mb-0">Total Gym Owner</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-primary">
                    <i class="ti ti-users ti-26px"></i>
                    </span>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                    <span class="text-heading">Active Gym Owner</span>
                    <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">4,567</h4>
                    <p class="text-success mb-0">(+18%)</p>
                    </div>
                    <small class="mb-0">Last week analytics </small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-danger">
                    <i class="ti ti-user-plus ti-26px"></i>
                    </span>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                    <span class="text-heading">Active Users</span>
                    <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">19,860</h4>
                    <p class="text-danger mb-0">(-14%)</p>
                    </div>
                    <small class="mb-0">Last week analytics</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-success">
                    <i class="ti ti-user-check ti-26px"></i>
                    </span>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                    <span class="text-heading">Pending Users</span>
                    <div class="d-flex align-items-center my-1">
                    <h4 class="mb-0 me-2">237</h4>
                    <p class="text-success mb-0">(+42%)</p>
                    </div>
                    <small class="mb-0">Last week analytics</small>
                </div>
                <div class="avatar">
                    <span class="avatar-initial rounded bg-label-warning">
                    <i class="ti ti-user-search ti-26px"></i>
                    </span>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
        <!-- Users List Table -->
        <div class="card">
            <div class="card-header header-elements">
                <h5 class="mb-0 me-2">Gym Owner List</h5>

                <div class="card-header-elements ms-auto">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add-gym-owner">
                        <span class="tf-icon ti ti-plus ti-xs me-1"></span>Create Gym Owner
                    </button>
                </div>
            </div>
            <div class="card-datatable text-nowrap">
                <table class="gym-owner-list-ajax table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th> <!-- Add an action column for Edit/Delete buttons -->
                    </tr>
                </thead>
                </table>
            </div>
        </div>

        
    </div>
    <!-- / Content -->

    <!-- Add User Modal -->
    <div class="modal fade" id="add-gym-owner" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-6">
                <h4 class="mb-2">Send Invitation to Gym Owner</h4>
              
                </div>
                <form id="createGymOwnerForm" class="row g-6">
                    @csrf
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="name">Full Name</label>
                        <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        placeholder="John"
                         />
                    </div>
               
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input
                        type="text"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="example@domain.com"/>
                    </div>
                
                    <div class="col-12 text-center">
                        <button class="btn btn-primary me-3 submit-loader d-none">
                            <i class="fa fa-circle-o-notch fa-spin" style="font-size:21px !important"></i>
                        </button>
                        <button type="submit" class="btn btn-primary me-3 submit">Send Invitation</button>

                        
                        <button
                        type="reset"
                        class="btn btn-label-secondary"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                        Cancel
                        </button>
                       
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
    <!--/ Add User Modal -->
</div>
@endsection

@push('scripts')
<script>
  
    $("document").ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
            // Initialize DataTable with AJAX source
        $('.gym-owner-list-ajax').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.gym_owners.ajax") }}', // Replace with your server-side route
                type: 'POST'
            },
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'email' },
                { data: 'status' },
                { data: 'created_at' },
                { data: 'action', orderable: false, searchable: false }
            ],
            responsive: true,
            language: {
                processing: "Loading data...",
                emptyTable: "No records found"
            }
        });

        
        $("#createGymOwnerForm").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 3,
                },
                email: {
                    required: true,
                    email: true,
                }
               
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    minlength: "Name must be at least 3 characters long",
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email address",
                },
               
            },
            submitHandler: function (form) {
                $(".submit").addClass("d-none")
                $(".submit-loader").removeClass("d-none")
                let formData = {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    _token: $('input[name="_token"]').val() // CSRF token
                };

                $.ajax({
                    url: "{{ route('admin.gym_owners.invitation') }}", // Laravel route
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        $('#add-gym-owner').modal('hide');
                        console.log("response :",response);
                        $(".submit").removeClass("d-none")
                        $(".submit-loader").addClass("d-none")
                    
                        toastr.success(response.message)
                        $('.gym-owner-list-ajax').DataTable().ajax.reload(null, false); // false = Do not reset pagination
                    },
                    error: function(xhr) {
                        console.log("xhr :",xhr.responseJSON)
                        $(".submit").removeClass("d-none")
                        $(".submit-loader").addClass("d-none")
                        toastr.error(xhr.responseJSON.message)
                    }
                });
            },
        });

    });
</script>
@endpush