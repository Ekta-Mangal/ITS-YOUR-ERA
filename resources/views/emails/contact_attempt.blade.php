<p>New contact attempt:</p>
<ul>
    <li><strong>Name:</strong> {{ $data['name'] }}</li>
    <li><strong>Email:</strong> {{ $data['email'] }}</li>
    <li><strong>Phone:</strong> {{ $data['phone'] ?? 'N/A' }}</li>
    <li><strong>Message:</strong><br>{{ nl2br(e($data['message'])) }}</li>
    <li><strong>IP:</strong> {{ request()->ip() }}</li>
    <li><strong>Time:</strong> {{ now()->toDateTimeString() }}</li>
</ul>


