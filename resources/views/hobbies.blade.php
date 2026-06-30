<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hobbies - Web Pribadi Gw</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            color: #2d3436;
            margin: 0;
            padding: 0;
        }

        /* Navigasi */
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
        nav a:hover {
            color: #a29bfe;
        }

        /* Header Hobi */
        main {
         max-width: 1200px; /* Kita gedein dari 900px ke 1200px */
         margin: 40px auto;
        padding: 0 20px;
        text-align: center;
}
        h1 {
            color: #2d3436;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        p.subtitle {
            color: #636e72;
            font-size: 1.1rem;
            margin-bottom: 40px;
        }

        /* Grid Layout buat Kartu Hobi */
        .hobby-list {
            display: grid;
            /* repeat(4, 1fr) artinya dibagi rata jadi 4 kolom sama besar */
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px;
}
        
        /* Desain Kartu (Card) */
        .hobby-item {
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden; /* Biar ujung foto ngikutin lengkungan kartu */
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: left;
            display: flex;
            flex-direction: column;
        }
        .hobby-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* FOTO LANDSCAPE ESTETIK */
        .hobby-img {
            width: 100%;
            height: 160px; /* Kita pasang tinggi 160px biar fix landscape memanjang */
            object-fit: cover; /* Foto otomatis kepotong tengah, anti gepeng/penyok */
            border-bottom: 3px solid #6c5ce7;
        }

        /* Konten Teks di dalam Kartu */
        .hobby-content {
            padding: 20px;
        }
        .hobby-content h3 {
            margin: 0 0 10px 0;
            color: #0984e3;
            font-size: 1.3rem;
        }
        .hobby-content p {
            margin: 0;
            color: #636e72;
            font-size: 0.95rem;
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
        <h1>🎯 Hobi & Aktivitas</h1>
        <p class="subtitle">Beberapa hal yang gw lakuin buat ngisi waktu luang.</p>

        <div class="hobby-list">
            
            <div class="hobby-item">
                <img src="/images/gaming.jpeg" alt="Foto Profil" class="profile-img">
                <div class="hobby-content">
                    <h3>🎮 Gaming</h3>
                    <p> main game story-driven buat ngelepas penat setelah ngoding seharian.</p>
                </div>
            </div>
            <div class="hobby-item">
               <img src="/images/coding.jpeg" alt="Foto Profil" class="profile-img">
                <div class="hobby-content">
                    <h3>💻 Ngoding</h3>
                    <p>Bikin project web keren pakai Laravel dan nyobain teknologi baru biar skill makin jago.</p>
                </div>                
            </div>     
            <div class="hobby-item">
                <img src="/images/motor.jpeg" alt="Foto Profil" class="profile-img">
                <div class="hobby-content">
                    <h3> 🛠️ automotif</h3>
                    <p>ngotak ngatik barang mechanical juga salah satu hobby gw</p>
                </div>
            </div>  
                        <div class="hobby-item">
                <img src="/images/foto.jpeg" alt="Foto Profil" class="profile-img">
                <div class="hobby-content">
                    <h3> 📸 Fotografi</h3>
                    <p>one of hobbies i hope really can freeze the moment.</p>
                </div>
            </div>            
         </div>

        </div>
    </main>

</body>
</html>