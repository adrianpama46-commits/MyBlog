@extends ('common.main')

@section('content')
<div class="container">
    <h2>Blogs</h2>

    @include('common.alerts')

    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Author</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($blogs as $blog)
                <tr>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->description }}</td>
                    <td>{{ $blog->user->name }}</td>
                    <td>{{ $blog->created_at->format('M j, Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No blogs yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
