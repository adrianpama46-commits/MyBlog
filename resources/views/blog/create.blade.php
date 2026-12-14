@extends ('common.main')

@section('content')
<div class="container">
    <h2>Create blog</h2>

    @include('common.alerts')

    <form method="POST" action="{{ route('blogs.store') }}">
        @csrf
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select class="form-select" id="user_id" name="user_id" required>
                <option value="">Pumili ng author...</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}" required>
        </div>
        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea class="form-control" id="body" name="body" rows="5" required>{{ old('body') }}</textarea>
        </div>
        <button class="btn btn-dark" type="submit">Publish blog</button>
    </form>
</div>
@endsection
