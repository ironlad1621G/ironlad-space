<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Web Pribadi Gw</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            color: #2d3436;
            margin: 0;
            padding: 0;
        }
        nav {
            background-color: #ffffff;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        nav a {
            text-decoration: none;
            color: #6c5ce7;
            font-weight: 600;
            margin: 0 15px;
            font-size: 16px;
            transition: 0.3s;
        }
        nav a:hover { color: #a29bfe; }
        
        main {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        h1 { margin: 0; color: #2d3436; }
        .btn-add {
            background: #6c5ce7;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        /* Grid Layout buat Daftar Postingan */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .blog-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        /* Gambar Cover Blog */
        .blog-cover {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .blog-content {
            padding: 20px;
        }
        .blog-meta {
            font-size: 0.8rem;
            color: #b2bec3;
            margin-bottom: 10px;
        }
        .blog-title {
            margin: 0 0 10px 0;
            font-size: 1.25rem;
            color: #2d3436;
        }
        .blog-text {
            color: #636e72;
            font-size: 0.9rem;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <nav>
        <a href="/">🏠 Home</a>
        <a href="/posts">📋 Blog</a>
        <a href="/hobbies">🎯 Hobbies</a>
    </nav>

    <main>
        <div class="header-area">
            <h1>📋 Artikel Blog</h1>
            <a href="/posts/create" class="btn-add">📝 Tulis Artikel</a>
        </div>

        <div class="blog-grid">
            @foreach($posts as $post)
                <div class="blog-card">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=500" alt="Cover Blog" class="blog-cover">
                    
                    <div class="blog-content">
                        <div class="blog-meta">Oleh: <strong>{{ $post->author }}</strong> | {{ $post->created_at->format('d M Y') }}</div>
                        <h3 class="blog-title">{{ $post->title }}</h3>
                        <p class="blog-text">{{ Str::limit($post->content, 100) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

</body>
</html>