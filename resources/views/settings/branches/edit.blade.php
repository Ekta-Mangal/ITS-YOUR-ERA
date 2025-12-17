<form action="{{ route('branches.update') }}" method="post" id="editBranch" enctype="multipart/form-data">
    @csrf
    <input name="id_edit" type="hidden" value="{{ $data->id }}" class="form-control" id="id_edit">
    <div class="card card-info card-outline">
        <div class="card-body">
            <div class="row">
                <!--First Name -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Branch Name<span class="text-danger">*</span></label>
                        <input name="name" type="text" class="form-control" value="{{ $data->name }}" id="name" placeholder="Enter Branch Name">
                    </div>
                </div>
                
                <!-- Address Line 1 -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line1">Address Line 1<span class="text-danger">*</span></label>
                        <textarea name="address_line1" class="form-control" id="address_line1" rows="1" placeholder="Enter Address Line 1">{{ $data->address_line1 }}</textarea>
                    </div>
                </div>

                <!-- Address Line 2 -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line2">Address Line 2</label>
                        <textarea name="address_line2" class="form-control" id="address_line2" rows="1" placeholder="Enter Address Line 2">{{ $data->address_line2 }}</textarea>
                    </div>
                </div>
                
                <!-- Address Line 3 -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="address_line3">Address Line 3</label>
                        <textarea name="address_line3" class="form-control" id="address_line3" rows="1" placeholder="Enter Address Line 3">{{ $data->address_line3 }}</textarea>
                    </div>
                </div>

                <!-- City -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="city">City<span class="text-danger">*</span></label>
                        <input name="city" type="text" class="form-control" id="city"
                            value="{{ $data->city }}" placeholder="Enter City">
                    </div>
                </div>

                <!-- County -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="county">County</label>
                        <input name="county" type="text" class="form-control" id="county"
                            value="{{ $data->county }}" placeholder="Enter County">
                    </div>
                </div>

                <!-- Postcode -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="postcode">Postcode<span class="text-danger">*</span></label>
                        <input name="postcode" type="text" class="form-control" id="postcode"
                            value="{{ $data->postcode }}" placeholder="Enter Postcode">
                    </div>
                </div>

               <!-- Country Code -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_code">Country<span class="text-danger">*</span></label>
                        <select name="country_code" id="country_code" class="form-control select2bs4" required>
                            <option value="">Select Country</option>
                            @foreach($countries as $isoCode => $name)
                                <option value="{{ $isoCode }}" {{ $data->country_code == $isoCode ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Branch Status -->
               <div class="col-md-6">
                    <div class="form-group">
                        <label>Branch Status<span class="text-danger">*</span></label>
                        <select class="form-control select2bs4" style="width: 100%;" name="is_active" id="is_active">
                            <option value="">Select Branch Status</option>
                            <option value="1" {{ $data->is_active == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $data->is_active == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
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
    $(function() {
        $('#editBranch').validate({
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
