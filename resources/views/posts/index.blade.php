<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .card {
            border-radius: 12px;
        }
        .btn-custom {
            border-radius: 6px;
        }
    </style>
</head>

<body>
<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📚 All Blog Posts</h2>
        <a href="{{ route('posts.create') }}" class="btn btn-primary btn-custom">+ Create Post</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($posts->count() == 0)
        <div class="alert alert-warning text-center">
            No posts found. Click <b>Create Post</b> to add one.
        </div>
    @endif

    <div class="row">
        @foreach($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm p-3">

                    <h5 class="fw-bold">{{ $post->title }}</h5>

                    <p>{{ Str::limit($post->content, 100) }}</p>

                    <div class="d-flex justify-content-between mt-3">

                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-info btn-sm text-white">
                            View
                        </a>

                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
