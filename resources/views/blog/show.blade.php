@extends('common.main')

@section('content')
<div class="container">
    @include('common.alerts')

    <h1>{{ $blog->title }}</h1>
    <p class="text-secondary">
        {{ $blog->user?->name }}
        @if ($blog->category)
            <span class="badge text-bg-info">{{ $blog->category->name }}</span>
        @endif
        @foreach ($blog->tags as $tag)
            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="badge text-bg-light text-decoration-none">#{{ $tag->name }}</a>
        @endforeach
        {{ $blog->created_at->format('M j, Y') }}
    </p>

    <div class="trix-content mb-4">{!! $blog->body !!}</div>

    <h5>Comments ({{ $comments->count() }})</h5>

    @foreach ($comments as $comment)
        <div class="border rounded p-2 mb-2">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>{{ $comment->user?->name }}</strong>
                    <small class="text-secondary">{{ $comment->created_at->diffForHumans() }}</small>
                </div>
                <a href="#" class="text-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#deleteComment{{ $comment->id }}">Delete</a>
            </div>
            <div>{{ $comment->body }}</div>
        </div>

        <x-delete-modal id="deleteComment{{ $comment->id }}" title="Delete comment?" :action="route('comments.destroy', $comment)">
            This comment will be deleted.
        </x-delete-modal>
    @endforeach

    <form method="POST" action="{{ route('comments.store', $blog) }}" class="mt-3">
        @csrf
        <select name="user_id" class="form-select w-auto mb-2" required>
            <option value="">Comment as...</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }}</option>
            @endforeach
        </select>
        <textarea name="body" class="form-control mb-2" rows="3" maxlength="1000" placeholder="Write a comment" required>{{ old('body') }}</textarea>
        <button type="submit" class="btn btn-dark">Post comment</button>
    </form>
</div>
@endsection
