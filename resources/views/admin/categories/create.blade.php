@include('include.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Add Category</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        @include('admin.categories.partials.form')
    </form>
</div>
@endsection
