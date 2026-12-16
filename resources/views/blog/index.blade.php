@extends('common.main')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Blogs</h2>
        <a href="{{ route('blogs.create') }}" class="btn btn-dark">New blog</a>
    </div>

    @include('common.alerts')

    <form method="GET" action="{{ route('blogs.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title">
        </div>
        <div class="col-md-3">
            <select name="user_id" class="form-select">
                <option value="">All authors</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-dark">Filter</button>
        </div>
    </form>

    <div class="row g-3 mb-3">
        @forelse ($blogs as $blog)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        @if ($blog->category)
                            <span class="badge text-bg-info">{{ $blog->category->name }}</span>
                        @endif
                        <h5 class="mt-2"><a href="{{ route('blogs.show', $blog) }}" class="text-reset text-decoration-none">{{ $blog->title }}</a></h5>
                        <p class="mb-0">{{ Str::limit($blog->description, 90) }}</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between small">
                        <span>{{ $blog->user?->name }} · {{ $blog->created_at->format('M j') }}</span>
                        <span>
                            <a href="{{ route('blogs.edit', $blog) }}" class="text-decoration-none">Edit</a>
                            <a href="#" class="text-danger text-decoration-none ms-2" data-bs-toggle="modal" data-bs-target="#deleteBlog{{ $blog->id }}">Delete</a>
                        </span>
                    </div>
                </div>

                <x-delete-modal id="deleteBlog{{ $blog->id }}" title="Delete blog?" :action="route('blogs.destroy', $blog)">
                    "{{ $blog->title }}" will be moved to Trash. It can be restored.
                </x-delete-modal>
            </div>
        @empty
            <p>No blogs found.</p>
        @endforelse
    </div>

    {{ $blogs->links() }}
</div>
@endsection
