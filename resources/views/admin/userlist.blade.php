@include('admin.layouts.header')
@include('admin.layouts.sidebar')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />


<!--end::Sidebar-->
<!--begin::App Main-->
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">User Dashboard</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">

            <!--end::Row-->
            <!--begin::Row-->
            <div class="row">

                <div class="container-fluid">
                    <!--begin::Row-->
                    <div class="text-end">
                        <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addUserModal">
                            Add User
                        </button>

                        <button type="button" class="btn btn-secondary "
                            onclick="window.location='{{ route('admin.dashboard') }}'">
                            Back
                        </button> -->

                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-8">
                                <div class="card-header">
                                    <h3 class="card-title">User List</h3>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">
                                    <table class="table table-bordered" id="userTable" role="table">
                                        <thead>
                                            <tr>
                                                <th style="width: 10px" scope="col">#</th>
                                                <th scope="col">User Name</th>

                                                <th scope="col">phone</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Company Name</th>
                                                <th scope="col">Status</th>
                                                <th style="width: 40px" scope="col">Action Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>


                                            @foreach ($users as $value)
                                                <tr class="align-middle">
                                                    <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                                                    <td>{{ $value->name }}</td>

                                                    <td>{{ $value->phone ?? 'N/A' }}</td>
                                                        <td>{{ $value->distributor ? $value->distributor->company_name : '-' }}</td>
                                                    <td>{{ $value->email }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $value->status ? 'success' : 'danger' }}">
                                                            {{ $value->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary editUserBtn"
                                                            data-id="{{ $value->id }}"
                                                            data-name="{{ $value->name }}"
                                                            data-email="{{ $value->email }}"
                                                            data-phone="{{ $value->phone }}"                                    
                                                            data-role="{{ $value->role }}"
                                                            data-status="{{ $value->status }}" 
                                                                data-company_name="{{ $value->distributor ? $value->distributor->company_name : '' }}"
                                                                data-gst_number="{{ $value->distributor ? $value->distributor->gst_number : '' }}"
                                                                data-pan_number="{{ $value->distributor ? $value->distributor->pan_number : '' }}"
                                                                data-address="{{ $value->distributor ? $value->distributor->address : '' }}"
                                                                data-city="{{ $value->distributor ? $value->distributor->city : '' }}"
                                                                data-state="{{ $value->distributor ? $value->distributor->state : '' }}"
                                                                data-pincode="{{ $value->distributor ? $value->distributor->pincode : '' }}"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editUserModal" title="Edit">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>

                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                      <div class="d-flex justify-content-center mt-3">
                                            {{ $users->onEachSide(1)->links('pagination::bootstrap-4') }}
                                    </div>
                                </div>
                                <!-- /.card-body -->

                            </div>
                            <!-- /.card -->
                            <!-- /.card -->
                        </div>
                        <!-- /.col -->

                        <!-- /.col -->
                    </div>
                    <!--end::Row-->
                </div>
                <!-- Start col -->

                <!-- /.Start col -->
                <!-- Start col -->

                <!-- /.Start col -->
            </div>
            <!-- /.row (main row) -->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
<!--end::App Main-->


<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id" id="edit_id">

                    <div class="row">
                    
                        <div class="col-md-6 mb-3">
                            <label>Name</label>
                            <input type="text" id="name" name="name" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" id="email" name="email" class="form-control" readonly>
                        </div>

                         <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" id="phone" name="phone" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Role</label>
                            <select name="role" id="role" class="form-control" readonly>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Company Name</label>
                            <input type="text" id="company_name" name="company_name" class="form-control">
                        </div>
                         <div class="col-md-6 mb-3">
                            <label>GST Number</label>
                            <input type="text" id="gst_number" name="gst_number" class="form-control">
                        </div> 
                        <div class="col-md-6 mb-3">
                            <label>PAN Number</label>
                            <input type="text" id="pan_number" name="pan_number" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Address</label>
                            <input type="text" id="address" name="address" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>City</label>
                            <input type="text" id="city" name="city" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>State</label>
                            <input type="text" id="state" name="state" class="form-control">
                        </div>
                          <div class="col-md-6 mb-3">
                            <label>Pincode</label>
                            <input type="number" id="pincode" name="pincode" class="form-control">
                        </div>
                        

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#userTable').DataTable({
            "paging": false, // ❗ Disable DataTables pagination
            "info": false, // Optional: hide "showing X of Y"
            "ordering": true,
            "searching": true,
            "lengthChange": false, // Hide "show 10 entries"
            "dom": '<"top" f>rt<"clear">' // Cleaner UI
        });
    });
</script>
<script>
    $(document).on('click', '.editUserBtn', function() {
        $('#edit_id').val($(this).data('id'));
        $('#name').val($(this).data('name'));
        $('#email').val($(this).data('email'));
        $('#phone').val($(this).data('phone'));
        $('#role').val($(this).data('role'));
        $('#company_name').val($(this).data('company_name'));
        $('#gst_number').val($(this).data('gst_number'));
        $('#pan_number').val($(this).data('pan_number'));
        $('#address').val($(this).data('address'));
        $('#city').val($(this).data('city'));
        $('#state').val($(this).data('state'));
        $('#pincode').val($(this).data('pincode'));


        
        $('#status').val($(this).data('status'));

        let id = $(this).data('id');
        $('#editUserForm').attr('action', '/users/update/' + id);
    });
</script>

<script>
    function togglePassword(inputId, iconSpan) {
        const input = document.getElementById(inputId);
        const icon = iconSpan.querySelector("i");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        }
    }
</script>


@include('admin.layouts.footer')
