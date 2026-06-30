<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Web Pribadi Gw</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #7f7979;
            color: #2d3436;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-card {
            background: rgb(255, 251, 251);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }
        /* Style buat Foto Profil */
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #00aaff;
            margin-bottom: 20px;
        }
        h1 { margin: 10px 0 5px 0; font-size: 2rem; color: #2d3436; }
        p.bio { color: #636e72; font-size: 0.95rem; margin-bottom: 30px; }
        
        /* Desain Tombol Menu */
        .menu-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .btn {
            background: #00aaff;
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.2);
        }
        .btn:hover {
            background: #00aaff;
            transform: translateY(-2px);
        }
        .btn-outline {
            background: transparent;
            color: #00aaff;
            border: 2px solid #00aaff;
            box-shadow: none;
        }
        .btn-outline:hover {
            background: #00aaff;
            color: white;
        }
    </style>
</head>
<body>

    <div class="profile-card">
        <img src="/images/profile.jpeg" alt="Foto Profil" class="profile-img">
        
        <h1>Halo, Gw IRONLAD1621G</h1>
        <p class="bio">Selamat datang di kegiatan gabutan gw. Tempat gw berbagi cerita, hobi, dan perjalanan ngoding gw.</p>
        
        <div class="menu-buttons">
            <a href="/posts" class="btn">📋 Kunjungi Blog</a>
            <a href="/hobbies" class="btn">🎯 Lihat Hobi Gw</a>
            <a href="/posts/create" class="btn btn-outline">📝 Tulis Post Baru</a>
        </div>
    </div>

</body>
</html>