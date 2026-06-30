<!DOCTYPE html>
<html>
<head>
    <title>Blog - Edit Post</title>
    <style>
        body { font-family: Arial; margin: 20px; max-width: 600px; }
        form { background: #f5f5f5; padding: 20px; border-radius: 5px; }
        input, textarea { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ddd; }
        button { background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; }
        a { color: blue; text-decoration: none; }
    </style>
</head>
<body>
    <h1>✏️ Edit Post</h1>
    
    <form action="/posts/{{ $post->id }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Judul Post:</label>
        <input type="text" name="title" value="{{ $post->title }}" required>
        
        <label>Penulis:</label>
        <input type="text" name="author" value="{{ $post->author }}">
        
        <label>Isi Post:</label>
        <textarea name="content" rows="8" required>{{ $post->content }}</textarea>
        
        <button type="submit">💾 Update Post</button>
        <a href="/posts">← Kembali</a>
    </form>
</body>
</html>