<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
        }
        input, textarea, button {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
        }
        img {
            max-width: 100%;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center">Edit Post</h2>

<form method="POST" action="{{ route('posts.update', $post->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $post->title }}" required>

    <textarea name="des" rows="5" required>{{ $post->des }}</textarea>

    @if($post->image)
        <img src="{{ asset('uploads/'.$post->image) }}">
    @endif

    <input type="file" name="image">

    <button type="submit">Update Post</button>
</form>

</body>
</html>
