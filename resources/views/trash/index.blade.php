@extends('common.main')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Trash</h2>
    @include('common.alerts')
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Deleted Users</h5>
        </div>
        <div class="card-body p-0">
            @if($deletedUsers->isEmpty())
                <p class="text-muted p-3 mb-0">No deleted users in Trash.</p>
            @else
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Deleted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deletedUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->deleted_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    {{-- 3. Restore Link --}}
                                    <form action="{{ route('trash.users.restore', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-link btn-sm p-0 me-3 text-success">
                                            Restore
                                        </button>
                                    </form>
                                    <button type="button"
                                            class="btn btn-link btn-sm p-0 text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteUserModal-{{ $user->id }}">
                                        Delete forever
                                    </button>
                                    <x-delete-modal
                                        id="deleteUserModal-{{ $user->id }}"
                                        title="Delete User Forever"
                                        :action="route('trash.users.force-delete', $user->id)">
                                        Are you sure you want to permanently delete <strong>{{ $user->name }}</strong>? This action cannot be undone.
                                    </x-delete-modal>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Deleted Blogs</h5>
        </div>
        <div class="card-body p-0">
            @if($deletedBlogs->isEmpty())
                <p class="text-muted p-3 mb-0">No deleted blogs in Trash.</p>
            @else
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Deleted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deletedBlogs as $blog)
                            <tr>
                                <td>{{ $blog->title }}</td>
                                <td>{{ $blog->user->name ?? 'Unknown Author' }}</td>
                                <td>{{ $blog->deleted_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    {{-- 3. Restore Link --}}
                                    <form action="{{ route('trash.blogs.restore', $blog->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-link btn-sm p-0 me-3 text-success">
                                            Restore
                                        </button>
                                    </form>
                                    <button type="button"
                                            class="btn btn-link btn-sm p-0 text-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteBlogModal-{{ $blog->id }}">
                                        Delete forever
                                    </button>
                                    <x-delete-modal
                                        id="deleteBlogModal-{{ $blog->id }}"
                                        title="Delete Blog Forever"
                                        :action="route('trash.blogs.force-delete', $blog->id)">
                                        Are you sure you want to permanently delete <strong>{{ $blog->title }}</strong>? This action cannot be undone.
                                    </x-delete-modal>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection