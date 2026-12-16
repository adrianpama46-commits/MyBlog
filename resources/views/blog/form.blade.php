@extends('common.main')

@section('content')
<div class="container">
    <h2>{{ $blog->exists ? 'Edit blog' : 'Create blog' }}</h2>

    @include('common.alerts')

    <form method="POST" action="{{ $blog->exists ? route('blogs.update', $blog) : route('blogs.store') }}">
        @csrf
        @if ($blog->exists)
            @method('PUT')
        @endif

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Author</label>
                <select name="user_id" class="form-select" required>
                    <option value="">Choose author</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('user_id', $blog->user_id) == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $blog->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" maxlength="255" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" value="{{ old('description', $blog->description) }}" maxlength="255">
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Tags</label>
            @foreach ($tags as $tag)
                <div class="form-check form-check-inline">
                    <input type="checkbox" class="form-check-input" id="tag{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}"
                        @checked(in_array($tag->id, session()->hasOldInput() ? old('tags', []) : $blog->tags->pluck('id')->all()))>
                    <label class="form-check-label" for="tag{{ $tag->id }}">#{{ $tag->name }}</label>
                </div>
            @endforeach
        </div>

        <div class="mb-3">
            <label class="form-label">Body</label>
            <input type="hidden" id="body" name="body" value="{{ old('body', $blog->body) }}">
            <trix-editor input="body" class="form-control"></trix-editor>
        </div>

        <button type="submit" class="btn btn-dark">{{ $blog->exists ? 'Save changes' : 'Publish blog' }}</button>
    </form>
</div>
@endsection
