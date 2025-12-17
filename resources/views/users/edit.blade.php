<form action="{{ route('users.update') }}" method="post" id="editUser" enctype="multipart/form-data">
    @csrf
    <input name="id_edit" type="hidden" value="{{ $data->id }}" class="form-control" id="id_edit">
    <div class="card card-info card-outline">
        <div class="card-body">
            <div class="row">
                <!--First Name -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="first_name">First Name<span class="text-danger">*</span></label>
                        <input name="first_name" type="text" class="form-control" value="{{ $data->first_name }}" id="first_name" placeholder="Enter First Name">
                    </div>
                </div>
                
                <!-- Last Name -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="last_name">Last Name<span class="text-danger">*</span></label>
                        <input name="last_name" type="text" class="form-control" value="{{ $data->last_name }}" id="last_name" placeholder="Enter Last Name">
                    </div>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email<span class="text-danger">*</span></label>
                        <input name="email" type="email" class="form-control" value="{{ $data->email }}" id="email" placeholder="Enter Email">
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone_number">Phone Number<span class="text-danger">*</span></label>
                        <input name="phone_number" type="tel" class="form-control" value="{{ $data->phone_number }}" id="phone_number" placeholder="Enter Phone Number" autocomplete="off">
                    </div>
                </div>

                <!-- Alternate Phone Number -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="alternate_phone_number">Alternate Phone Number</label>
                        <input name="alternate_phone_number" type="tel" class="form-control" value="{{ $data->alternate_phone_number }}" id="alternate_phone_number" placeholder="Enter Alternate Phone Number" autocomplete="off">
                    </div>
                </div>

                <!-- Tenant Status -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>User Type<span class="text-danger">*</span></label>
                        <select class="form-control select2bs4" style="width: 100%;" name="type" id="type">
                            <option value="">Select User Type</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" {{ $data->type === $type ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>User Status<span class="text-danger">*</span></label>
                        <select class="form-control select2bs4" style="width: 100%;" name="status" id="status">
                            <option value="">Select User Status</option>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->value }}" {{ $data->status === $status ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Password<span class="text-danger">*</span></label>
                        <input name="password" type="password" class="form-control" id="password"
                            placeholder="Leave Blank For Old Password" autocomplete="off">
                    </div>
                </div>
                
            </div>
            <div class="card-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-info">Update</button>
            </div>
        </div>
    </div>
</form>

<!-- jQuery Validation -->
<script>
    $.validator.addMethod("strongPassword", function(value, element) {
        return this.optional(element) ||
            /[a-z]/.test(value) && // at least one lowercase
            /[A-Z]/.test(value) && // at least one uppercase
            /\d/.test(value) && // at least one digit
            /[^A-Za-z0-9]/.test(value); // at least one special char
    }, "Password must include lowercase, uppercase, number, and special character.");

    $(function() {
        $('#editUser').validate({
            rules: {
                first_name: {
                    required: true
                },
                last_name: {
                    required: true
                },
                email: {
                    required: true
                },
                phone_number: {
                    required: true
                },
                status: {
                    required: true
                },
                password: {
                    minlength: 8,
                    strongPassword: true
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            }
        });

        $('.select2bs4').select2({ theme: 'bootstrap4' });
    });
</script>
