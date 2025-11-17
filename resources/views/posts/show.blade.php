<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .card {
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📄 View Post</h2>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Back to Posts</a>
    </div>

    <div class="card">

        <h3 class="fw-bold">{{ $post->title }}</h3>

        <p class="mt-3" style="font-size: 1.1rem;">
            {{ $post->content }}
        </p>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">
                ✏️ Edit
            </a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">
                    🗑️ Delete
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>
