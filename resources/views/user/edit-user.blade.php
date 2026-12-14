@extends('common.main')

@section('content')
<div class="container">
    <h2>Edit User</h2>

    @include('common.alerts')

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name"
                     value="{{ old('name', $user->name) }}" maxlength="255" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                     value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="status_id" class="form-label">Status</label>
            <select class="form-select" id="status_id" name="status_id">
                <option value="">No status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}" @selected(old('status_id', $user->status_id) == $status->id)>
                            {{ $status->display_name }}
                        </option>
                    @endforeach
            </select>
        </div>

        <button type="submit" class= "btn btn-dark">Update user</button>
        <a href="{{ route('users.index') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection