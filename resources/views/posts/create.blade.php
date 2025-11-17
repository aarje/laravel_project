<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
<h1>Create New Post</h1>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <label>Title:</label>
    <input type="text" name="title"><br><br>

    <label>Content:</label>
    <textarea name="content"></textarea><br><br>

    <button type="submit">Save</button>
</form>
</body>
</html>
