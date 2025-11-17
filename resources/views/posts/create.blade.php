<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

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
        <h2 class="fw-bold">✏️ Create New Post</h2>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Back to Posts</a>
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some issues with your input.
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Post Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter post title">
            </div>
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="5" placeholder="Write your content here..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                💾 Save Post
            </button>
        </form>
    </div>

</div>

</body>
</html>
