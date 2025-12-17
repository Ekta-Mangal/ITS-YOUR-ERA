@include('include.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Edit Product</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.products.partials.form')
    </form>
</div>
@endsection
