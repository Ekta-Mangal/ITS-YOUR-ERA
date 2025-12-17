<!-- Document Edit Form -->
<form action="{{ route('attachments.update') }}" method="post" id="editDocs" enctype="multipart/form-data">
    @csrf
    <input name="id_edit" type="hidden" value="{{ $attachment->id }}" class="form-control" id="id_edit">
    <div class="card card-info card-outline">
        <div class="card-body">
            <div class="row">
                <!-- Document Type -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="type">Document Type<span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-control select2bs4" style="width: 100%;">
                            <option value="">Select Document Type</option>
                            <option value="1" {{ $attachment->type->value == 1 ? 'selected' : '' }}>Tenant</option>
                            <option value="2" {{ $attachment->type->value == 2 ? 'selected' : '' }}>Landlord</option>
                            <option value="3" {{ $attachment->type->value == 3 ? 'selected' : '' }}>Property</option>
                            {{-- <option value="4" {{ $attachment->type->value == 4 ? 'selected' : '' }}>Lease</option> --}}
                        </select>
                    </div>
                </div>

                <!-- Related To -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="related_id">Related To<span class="text-danger">*</span></label>
                        <select name="related_id" id="related_id" class="form-control select2bs4" style="width: 100%;">
                            <option value="">Select Related To</option>
                            @foreach($relatedData as $item)
                                <option value="{{ $item->id }}" {{ $item->id == $attachment->related_id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Title -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title">Title<span class="text-danger">*</span></label>
                        <input name="title" type="text" class="form-control" id="title" 
                               value="{{ $attachment->title }}" placeholder="Enter Title">
                    </div>
                </div>

                <!-- Description -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description">Description<span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" id="description" rows="1">{{ $attachment->description }}</textarea>
                    </div>
                </div>

                <!-- Document Expiry Date -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="expiration_date">Document Expiration Date<span class="text-danger">*</span></label>
                        <input type="date" name="expiration_date" id="expiration_date" class="form-control"
                               value="{{ $attachment->expiration_date }}">
                    </div>
                </div>

                <!-- Document Upload -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="file">Attach File</label>
                        <input type="file" name="file" class="form-control" id="file"
                              accept=".pdf,application/pdf,
                                    .doc,application/msword,
                                    .docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document,
                                    .jpg,.jpeg,image/jpeg,
                                    .png,image/png"
                            style="padding: 0.17rem .3rem .17rem 0.3rem;">
                        <small class="form-text text-muted">
                            Allowed: PDF, DOC, DOCX, JPG, JPEG, PNG
                        </small>
                        @if($attachment->file_path)
                            <p class="mt-2">Current File: 
                                <a href="{{ asset($attachment->file_path) }}" target="_blank">View</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-center">
                <button type="submit" class="btn btn-info">Update</button>
            </div>
        </div>
    </div>
</form>

<!-- Validation + JS -->
<script>
    $(function () {
        $('#editDocs').validate({
            rules: {
                type: { required: true },
                related_id: { required: true },
                title: { required: true },
                description: { required: true },
                expiration_date: { required: true, date: true }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function (element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element) {
                $(element).removeClass('is-invalid');
            }
        });

        $('.select2bs4').select2({ theme: 'bootstrap4' });

         // AJAX for fetching related data
        $('#type').on('change', function () {
            let docType = $(this).val();

            if (docType) {
                $.ajax({
                    url: "{{ route('attachments.getRelated') }}",
                    type: "GET",
                    data: { type: docType },
                    success: function (response) {
                        let relatedDropdown = $('#related_id');
                        relatedDropdown.empty().append('<option value="">Select Related To</option>');

                        if (response.data && response.data.length > 0) {
                            $.each(response.data, function (key, item) {
                                relatedDropdown.append('<option value="' + item.id + '">' + item.name + '</option>');
                            });
                        } else {
                            relatedDropdown.append('<option value="">No data found</option>');
                        }
                    },
                    error: function () {
                        alert("Error fetching data.");
                    }
                });
            } else {
                $('#related_id').empty().append('<option value="">Select Related To</option>');
            }
        });

        // Restrict expiry date
        const today = new Date().toISOString().split('T')[0];
        $('#expiration_date').attr('min', today);
    });
</script>
