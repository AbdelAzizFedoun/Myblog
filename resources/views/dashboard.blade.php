@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Feed</h3>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Create Post</a>
        </div>

        @forelse ($posts as $post)
            <div class="post-card">
                <div class="post-header">
                    <div class="user-avatar">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $post->user->name }}</div>
                        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                    </div>
                </div>

                <div class="post-title">{{ $post->title }}</div>
                <div class="post-content">{{ $post->content }}</div>

                @if ($post->image_url)
                    <img src="{{ $post->image_url }}" alt="Post image" class="img-fluid rounded mb-3" style="max-height: 400px; object-fit: cover; width: 100%;">
                @endif

                <div class="post-actions">
                    <form action="{{ route('likes.toggle', $post) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="action-btn {{ $post->isLikedBy(auth()->user()) ? 'liked' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 1.314C12.438-3.248 23.534 4.735 8 15-7.534 4.736 3.562-3.248 8 1.314z"/>
                            </svg>
                            <span>{{ $post->likes->count() }} {{ Str::plural('Like', $post->likes->count()) }}</span>
                        </button>
                    </form>

                    <button class="action-btn" onclick="document.getElementById('comment-form-{{ $post->id }}').scrollIntoView({behavior: 'smooth'})">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"/>
                        </svg>
                        <span>{{ $post->comments->count() }} {{ Str::plural('Comment', $post->comments->count()) }}</span>
                    </button>

                    @can('delete', $post)
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn" style="color: #dc3545;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                    <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                </svg>
                                <span>Delete</span>
                            </button>
                        </form>
                    @endcan
                </div>

                @if ($post->comments->count() > 0)
                    <div class="comments-section">
                        @foreach ($post->comments as $comment)
                            <div class="comment">
                                <div class="comment-header">
                                    <span class="comment-author">{{ $comment->user->name }}</span>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                        @can('delete', $comment)
                                            <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this comment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-btn">Delete</button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                                <div class="comment-content">{{ $comment->content }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div id="comment-form-{{ $post->id }}" class="comments-section">
                    <form action="{{ route('comments.store', $post) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" name="content" placeholder="Write a comment..." required maxlength="1000">
                            <button class="btn btn-primary" type="submit">Post</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <h5>No posts yet</h5>
                <p>Be the first to share something!</p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary mt-2">Create Post</a>
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection

