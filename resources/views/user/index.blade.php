@extends ('common.main')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Users</h2>
        <a href="{{ route('users.create') }}" class="btn btn-dark">Add user</a>
    </div>

    {{-- Flash message (green banner) - sits above the search box --}}
    @include('common.alerts')

    {{-- Search + status filter (one GET form) --}}
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Search name or email">
        </div>
        <div class="col-md-3">
            <select name="status_id" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}" @selected((string) $statusId === (string) $status->id)>
                        {{ $status->display_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-dark">Filter</button>
            <a href="{{ route('users.index') }}" class="btn btn-link text-reset text-decoration-none">Reset</a>
        </div>
    </form>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Blogs</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><x-status-badge :status="$user->status" /></td>
                    <td>{{ $user->blogs_count }} {{ Str::plural('post', $user->blogs_count) }}</td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $user) }}" class="text-decoration-none">Edit</a>
                        <a href="#" class="text-danger text-decoration-none ms-2"
                           data-bs-toggle="modal" data-bs-target="#deleteUser{{ $user->id }}">Delete</a>

                        {{-- Delete confirmation dialog --}}
                        <div class="modal fade text-start" id="deleteUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Delete user</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Move <strong>{{ $user->name }}</strong> to Trash?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                        <form method="POST" action="{{ route('users.destroy', $user) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Move to Trash</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection