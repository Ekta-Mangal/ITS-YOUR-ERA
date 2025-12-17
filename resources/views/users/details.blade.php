<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="row">
            @php
                $fields = [
                    'First Name' => $data->first_name,
                    'Last Name' => $data->last_name,
                    'Email' => $data->email,
                    'Phone Number' => $data->phone_number,
                    'Alternate Phone Number' => $data->alternate_phone_number,
                    'User Created At' => $data->created_at?->format('d M Y, h:i A'),
                    'User Status' => $data->status_label ?? 'N/A',
                    'User Type' => $data->type_label ?? 'N/A',
                ];
            @endphp

            @foreach ($fields as $label => $value)
                <div class="col-md-6 mb-4">
                    <div class="border p-3 rounded bg-light h-100">
                        <label class="font-weight-bold text-secondary">{{ $label }}</label>
                        <p class="mb-0 text-dark">{{ $value }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
