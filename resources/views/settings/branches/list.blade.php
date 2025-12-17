@extends('include.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="row"></div>
                    <div class="container-fluid">
                        <br>
                        <div class="row">
                            <div class="col-12">
                                <div class="card card-info1">
                                    <div class="card-header">
                                        <h3 class="card-title mt-2 font-weight-bold"><b>Branch Management</b></h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-block btn-color text-white form-control"
                                                onclick="add()">
                                                <i class="fa fa-plus icon-white"></i>
                                                Add Branch
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <table id="manageData" class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th>Branch Name</th>
                                                    <th>Address</th>
                                                    <th>City</th>
                                                    <th>Postcode</th>
                                                    <th>Country</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600">
                                                @if (!empty($data))
                                                    @foreach ($data as $branch)
                                                        <tr>
                                                            <td>{{ $branch->name }}</td>
                                                            <td>
                                                                {{ $branch->address_line1 }}
                                                                @if($branch->address_line2), {{ $branch->address_line2 }} @endif
                                                                @if($branch->address_line3), {{ $branch->address_line3 }} @endif
                                                            </td>
                                                            <td>{{ $branch->city }}</td>
                                                            <td>{{ $branch->postcode }}</td>
                                                            <td>{{ $branch->country_name ?? $branch->country_code }}</td>
                                                           <td>
                                                                @if($branch->is_active == 1)
                                                                    <span class="badge fs-4 px-3 py-2" style="background-color: #C5DE7F; color: #000;">
                                                                        Active
                                                                    </span>
                                                                @else
                                                                    <span class="badge fs-4 px-3 py-2" style="background-color: #AED4FF; color: #000;">
                                                                        Inactive
                                                                    </span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a onclick="editBranch({{ $branch->id }})"
                                                                    href="#" class="btn btn-color btn-sm"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-default-lg-edit">
                                                                    <i class="fa fa-edit" data-toggle="tooltip"
                                                                        title="Edit Branch Details"
                                                                        style="padding:2px"></i>
                                                                </a>
                                                                <a href="#"
                                                                    onclick="deleteBranch({{ $branch->id }})"
                                                                    class="btn btn-danger btn-sm">
                                                                    <i class="fa fa-trash" data-toggle="tooltip"
                                                                        title="Delete Branch"
                                                                        style="padding:2px"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(function() {
            $('#manageData').DataTable({
                dom: "<'row mb-2'<'col-md-6'B><'col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                fixedHeader: true,
                buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    autoClose: true,
                    buttons: [
                        { extend: 'csv', text: 'Export as CSV' },
                        { extend: 'excel', text: 'Export as Excel' },
                    ]
                }],
            });
        });

        function add() {
            $.ajax({
                type: "get",
                url: "{{ route('branches.add') }}",
                success: function(data) {
                    $("#addModal").modal('show');
                    $('#addbody').html(data.html);
                }
            });
        }

        function editBranch(id) {
            $.ajax({
                type: "get",
                url: "{{ route('branches.edit') }}",
                data: { id },
                success: function(data) {
                    $("#editModal").modal('show');
                    $('#editbody').html(data.html);
                }
            });
        }

        function deleteBranch(id) {
            Swal.fire({
                title: 'Delete Branch?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('branches.delete') }}",
                        type: 'GET',
                        data: { id },
                        success: function(response) {
                            if (response.status === 'success') {
                                toastr.success(response.message);
                                setTimeout(() => { location.reload(true); }, 1200);
                            } else {
                                toastr.error(response.message || 'Delete failed');
                            }
                        },
                        error: function() {
                            toastr.error('Delete failed');
                        }
                    });
                }
            });
        }
    </script>

    <!-- Modals -->
    <div id="addModal" class="modal fade">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h4 class="modal-title">New Branch Details</h4>
                    <button type="button" class="close" data-dismiss="modal" style="color: #ffffff">&times;</button>
                </div>
                <div class="card-body" id="addbody"></div>
            </div>
        </div>
    </div>

    <div id="editModal" class="modal fade">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h4 class="modal-title">Update Branch Details</h4>
                    <button type="button" class="close" data-dismiss="modal" style="color: #ffffff">&times;</button>
                </div>
                <div class="card-body" id="editbody"></div>
            </div>
        </div>
    </div>
@endsection
