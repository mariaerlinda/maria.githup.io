<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | SMKN 2 Jakarta</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <a href="index.php" class="logo">SMKN 2 JAKARTA</a>
            <nav class="nav-links">
                <a href="index.php" class="active">Beranda</a>
                <a href="daftar.php">Daftar</a>
                <a href="login.php">Login Admin</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="hero" style="background: transparent; padding: 40px 20px;">
                <h1 style="font-size: 3.5rem; margin-bottom: 20px;">Selamat Datang di SMKN 2 JAKARTA</h1>
                <p style="font-size: 1.2rem; margin: 0 auto 40px auto; max-width: 700px;">Sistem Informasi Pendaftaran Peserta Didik Baru Terpadu. Langkah awal menuju masa depan cerah dengan pendidikan berkualitas tinggi dan lingkungan positif terdepan.</p>
                <div class="actions">
                    <a href="daftar.php" class="btn-primary">Daftar Sekarang</a>
                    <a href="hasil.php" class="btn-secondary">Lihat Data Pendaftar</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 SMKN 2 JAKARTA. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>
