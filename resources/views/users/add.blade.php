<form action="{{ route('users.postadd') }}" method="post" id="addUser" enctype="multipart/form-data">
    @csrf
    <div class="card card-info card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="first_name">First Name<span class="text-danger">*</span></label>
                        <input name="first_name" type="text" class="form-control" id="first_name"
                            placeholder="Enter First Name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="last_name">Last Name<span class="text-danger">*</span></label>
                        <input name="last_name" type="text" class="form-control" id="last_name"
                            placeholder="Enter Last Name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email<span class="text-danger">*</span></label>
                        <input name="email" type="email" class="form-control" id="email"
                            placeholder="Enter Email">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="phone_number">Phone Number<span class="text-danger">*</span></label>
                        <input name="phone_number" type="tel" class="form-control" id="phone_number"
                            placeholder="Enter Phone Number" autocomplete="off">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="alternate_phone_number">Alternate Phone Number</label>
                        <input name="alternate_phone_number" type="tel" class="form-control" id="alternate_phone_number"
                            placeholder="Enter Alternate Phone Number" autocomplete="off">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>User Type<span class="text-danger">*</span></label>
                        <select class="form-control select2bs4" style="width: 100%;" name="type" id="type">
                            <option value="">Select User Type</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}">{{ $type->name }}</option>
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
                                <option value="{{ $status->value }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="password">Password<span class="text-danger">*</span></label>
                        <input name="password" type="password" class="form-control" id="password"
                            placeholder="Enter Password" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-info">Submit</button>
            </div>
        </div>
    </div>
</form>
<script>
    $.validator.addMethod("strongPassword", function(value, element) {
            return this.optional(element) ||
                /[a-z]/.test(value) && // has lowercase
                /[A-Z]/.test(value) && // has uppercase
                /\d/.test(value) && // has digit
                /[^A-Za-z0-9]/.test(value); // has special character
        },
        "Password must contain at least 1 lowercase letter, 1 uppercase letter, 1 number, and 1 special character.");

    $(function() {
        $('#addUser').validate({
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
                type: {
                    required: true
                },
                status: {
                    required: true
                },
                password: {
                    required: true,
                    minlength: 8,
                    strongPassword: true
                },
            },
            errorElement: 'span',
            errorPlacement: function(error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>

<script>
    $(function() {
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    });
</script>
