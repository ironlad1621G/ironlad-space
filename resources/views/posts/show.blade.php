<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>
    <style>
        body { font-family: Arial; margin: 20px; max-width: 700px; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .btn-secondary { background: gray; color: white; }
        .btn-primary { background: blue; color: white; }
    </style>
</head>
<body>
    <h1>{{ $post->title }}</h1>
    <p><small>Oleh: <strong>{{ $post->author }}</strong> | {{ $post->created_at->format('d/m/Y H:i') }}</small></p>
    <hr>
    
    <p>{{ nl2br($post->content) }}</p>
    
    <hr>
    <a href="/posts" class="btn btn-secondary">← Kembali</a>
    <a href="/posts/{{ $post->id }}/edit" class="btn btn-primary">Edit</a>
</body>
</html>