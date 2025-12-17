@extends('include.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="row">

                    </div>
                    <div class="container-fluid">
                        <br>
                        <div class="row">
                            <div class="col-12">
                                <div class="card card-info1 ">
                                    <div class="card-header">
                                        <h3 class="card-title mt-2 font-weight-bold"><b>Document Management</b></h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-block btn-color text-white form-control"
                                                data-inline="true" data-toggle="modal" onclick="add()"
                                                data-target="#addModal">
                                                <i class="fa fa-plus icon-white"></i> Add New Document
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <table id="manageData" class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th>Document Type</th>
                                                    <th>Document Related To</th>
                                                    <th>Document Title</th>
                                                    <th>Document Expiration</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600">
                                                @if (!empty($data))
                                                    @foreach ($data as $index => $result)
                                                        <tr>
                                                            <td>{{ $result->type_name }}</td>
                                                            <td>{{ $result->related_to }}</td>
                                                            <td>{{ $result->title }}</td>
                                                            <td>{{ $result->expiration_date }}</td>
                                                            <td>
                                                                {{-- View button --}}
                                                                @if (!empty($result->file_path))
                                                                    <a href="{{ asset($result->file_path) }}" target="_blank"
                                                                       class="btn btn-success btn-sm">
                                                                        <i class="fa fa-eye" data-toggle="tooltip"
                                                                            title="View Document" style="padding:2px"></i>
                                                                    </a>
                                                                @endif

                                                                {{-- Edit button --}}
                                                                <a onclick="editDocument({{ $result->id }})"
                                                                    href="#" class="btn btn-color btn-sm"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-default-lg-edit">
                                                                    <i class="fa fa-edit" data-toggle="tooltip"
                                                                        title="Edit Document Details"
                                                                        style="padding:2px"></i>
                                                                </a>

                                                                {{-- Delete button --}}
                                                                <a href="#"
                                                                    onclick="deleteDocument({{ $result->id }})"
                                                                    class="btn btn-danger btn-sm">
                                                                    <i class="fa fa-trash" data-toggle="tooltip"
                                                                        title="Delete Document Details"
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
            var table = $('#manageData').DataTable({
                dom: "<'row mb-2'<'col-md-6'B><'col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                fixedHeader: true,
                buttons: [{
                    extend: 'collection',
                    text: 'Export',
                    autoClose: true,
                    buttons: [{
                            extend: 'csv',
                            text: 'Export as CSV'
                        },
                        {
                            extend: 'excel',
                            text: 'Export as Excel'
                        },
                    ]
                }],
            });
        });

        function add() {
            $.ajax({
                type: "get",
                url: "{{ route('attachments.add') }}",
                success: function(data) {
                    $("#addModal").modal('show');
                    $('#addbody').html(data.html);
                }
            });
        }

        function editDocument(id) {
            $.ajax({
                type: "get",
                url: "{{ route('attachments.edit') }}",
                data: {
                    "id": id
                },
                success: function(data) {
                    $("#editModal").modal('show');
                    $('#editbody').html(data.html);
                }
            });
        }

        function deleteDocument(id) {
            Swal.fire({
                title: 'Delete Document?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('attachments.delete') }}",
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

    <!-- /.content-wrapper -->

    <div id="addModal" class="modal fade">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h4 class="modal-title">New Document Details:-</h4>
                    <button type="button" style="color: #ffffff" class="close" data-dismiss="modal"
                        aria-hidden="true">&times;</button>
                </div>
                <div class="card-body" id="addbody"></div>
            </div>
        </div>
    </div>

    <div id="editModal" class="modal fade">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h4 class="modal-title">Update Document Details:-</h4>
                    <button type="button" style="color: #ffffff" class="close" data-dismiss="modal"
                        aria-hidden="true">&times;</button>
                </div>
                <div class="card-body" id="editbody"></div>
            </div>
        </div>
    </div>
@endsection
