@include('include.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Edit Category</h1>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.categories.partials.form')
    </form>
</div>
@endsection
