<form action="{{ route('branches.postadd') }}" method="post" id="addBranch" enctype="multipart/form-data">
    @csrf
    <div class="card card-info card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Branch Name<span class="text-danger">*</span></label>
                        <input name="name" type="text" class="form-control" id="name"
                            placeholder="Enter Branch Name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line1">Address Line 1<span class="text-danger">*</span></label>
                        <textarea name="address_line1" class="form-control" id="address_line1" rows="1" placeholder="Enter Address Line 1"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line2">Address Line 2</label>
                        <textarea name="address_line2" class="form-control" id="address_line2" rows="1" placeholder="Enter Address Line 2"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line3">Address Line 3</label>
                        <textarea name="address_line3" class="form-control" id="address_line3" rows="1" placeholder="Enter Address Line 3"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="city">City<span class="text-danger">*</span></label>
                        <input name="city" type="text" class="form-control" id="city"
                            placeholder="Enter City">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="county">County</label>
                        <input name="county" type="text" class="form-control" id="county"
                            placeholder="Enter County">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="postcode">Postcode<span class="text-danger">*</span></label>
                        <input name="postcode" type="text" class="form-control" id="postcode"
                            placeholder="Enter Postcode">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_code">Country<span class="text-danger">*</span></label>
                        <select name="country_code" id="country_code" class="form-control select2bs4" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $isoCode => $name)
                                <option value="{{ $isoCode }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Branch Status<span class="text-danger">*</span></label>
                        <select class="form-control select2bs4" style="width: 100%;" name="is_active" id="is_active">
                            <option value="">Select Branch Status</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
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
    $(function() {
        $('#addBranch').validate({
            rules: {
                name: {
                    required: true
                },
                address_line1: {
                    required: true
                },
                city: {
                    required: true
                },
                postcode: {
                    required: true
                },
                country_code: {
                    required: true
                },
                is_active: {
                    required: true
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
