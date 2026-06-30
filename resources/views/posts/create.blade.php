<!DOCTYPE html>
<html>
<head>
    <title>Blog - Buat Post Baru</title>
    <style>
        body { font-family: Arial; margin: 20px; max-width: 600px; }
        form { background: #f5f5f5; padding: 20px; border-radius: 5px; }
        input, textarea { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ddd; }
        button { background: blue; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; }
        a { color: blue; text-decoration: none; }
    </style>
</head>
<body>
    <h1>📝 Buat Post Baru</h1>
    
    <form action="/posts" method="POST">
        @csrf
        
        <label>Judul Post:</label>
        <input type="text" name="title" required>
        
        <label>Penulis:</label>
        <input type="text" name="author" value="Admin">
        
        <label>Isi Post:</label>
        <textarea name="content" rows="8" required></textarea>
        
        <button type="submit">✅ Buat Post</button>
        <a href="/posts">← Kembali</a>
    </form>
</body>
</html>