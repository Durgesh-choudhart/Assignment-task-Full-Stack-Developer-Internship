@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="container mt-4">
    {{-- Create Post Section --}}
    @auth
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <label for="content" class="form-label fw-semibold mb-2">Create a Post</label>
                <textarea name="content" id="content" class="form-control mb-3"
                          rows="3" placeholder="What's on your mind?" required>{{ old('content') }}</textarea>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">Post</button>
                </div>
            </form>
        </div>
    </div>
    @endauth

    {{-- Public Feed --}}
    <h5 class="mb-3 fw-bold text-primary">Community Feed</h5>

    @forelse ($posts as $post)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="fw-semibold mb-0 text-dark">{{ $post->user->name }}</h6>
                        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                    </div>

                    {{-- Optional Edit/Delete buttons for owner --}}
                    @auth
                        @if(Auth::id() === $post->user_id)
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('posts.edit', $post->id) }}">Edit</a>
                                    </li>
                                    <li>
                                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @endauth
                </div>

                <p class="mt-3 mb-0">{{ $post->content }}</p>

                {{-- Bonus actions --}}
               <div class="mt-3 d-flex align-items-center gap-3">
                @auth
                <button type="button"
                    class="btn btn-sm btn-outline-primary like-btn"
                    data-id="{{ $post->id }}">
                    <i class="bi bi-hand-thumbs-up"></i>
                    <span class="like-text">
                        {{ $post->isLikedBy(auth()->user()) ? 'Unlike' : 'Like' }}
                    </span>
                    ({{ $post->likes->count() }})
                </button>
                @endauth

                <button class="btn btn-sm btn-outline-secondary" type="button"
                        data-bs-toggle="collapse" data-bs-target="#commentBox{{ $post->id }}">
                    <i class="bi bi-chat-left-text"></i> Comment ({{ $post->comments->count() }})
                </button>
            </div>

            {{-- Comment Box --}}
            <div class="collapse mt-3" id="commentBox{{ $post->id }}">
                @auth
                <form action="{{ route('posts.comment', $post->id) }}" method="POST">
                    @csrf
                    <textarea name="content" class="form-control mb-2" rows="2"
                            placeholder="Write a comment..."></textarea>
                    <button class="btn btn-sm btn-primary">Post Comment</button>
                </form>
                @endauth

                {{-- Existing Comments --}}
                <div class="mt-3">
                    @foreach($post->comments as $comment)
                        <div class="border rounded p-2 mb-2">
                            <strong>{{ $comment->user->name }}</strong>
                            <p class="mb-1">{{ $comment->content }}</p>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            </div>
        </div>
    @empty
        <div class="text-center text-muted mt-4">
            <p>No posts yet. Be the first to post!</p>
        </div>
    @endforelse

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.like-btn').forEach(button => {
        button.addEventListener('click', function() {
            const postId = this.dataset.id;

            fetch(`/posts/${postId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                this.innerHTML = `<i class="bi bi-hand-thumbs-up"></i> ${data.status === 'liked' ? 'Unlike' : 'Like'} (${data.likes_count})`;
            })
            .catch(err => console.error('Error:', err));
        });
    });
});
</script>
@endpush


