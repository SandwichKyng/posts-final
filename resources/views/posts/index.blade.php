<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

<h1>All Posts</h1>

{{-- Success message --}}
@if(session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

{{-- Posts list --}}
@forelse($posts as $post)
    <div class="post">
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->content }}</p>
        <small>Created at: {{ $post->created_at->format('d M Y H:i') }}</small>

        {{-- Delete button --}}
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="margin-top:10px;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this post?');">
                Delete
            </button>
        </form>
    </div>
@empty
    <p>No posts found.</p>
@endforelse

{{-- Create new post --}}
<a href="{{ route('posts.create') }}" class="create-link">Create New Post</a>

</body>
</html>