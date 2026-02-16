<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Online</title>
    <style>
        body { font-family: sans-serif; text-align: center; margin: 0; padding: 20px; }
        h1 { font-size: 36px; margin-bottom: 20px; font-weight: normal; }
        
        /* Gaya untuk Menu Navigasi */
        .navbar { display: flex; justify-content: center; margin-bottom: 40px; border: 2px solid black; max-width: 600px; margin: 0 auto 40px auto; }
        .navbar a { text-decoration: none; color: black; padding: 10px 30px; border-right: 2px solid black; font-weight: bold; }
        .navbar a:last-child { border-right: none; }
        .navbar a.active { background-color: #a4c2f4; } /* Warna biru untuk menu aktif */
        
        /* Gaya untuk Kotak Produk */
        .grid-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; max-width: 800px; margin: 0 auto; }
        .card { border: 2px solid black; padding: 15px; width: 200px; text-align: left; }
        
        /* Gaya untuk Kotak Gambar (Placeholder X) */
        .gambar-kotak { width: 100%; height: 150px; border: 2px solid black; position: relative; margin-bottom: 15px; overflow: hidden; }
        .gambar-kotak::before, .gambar-kotak::after { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; border: 1px solid black; }
        .gambar-kotak::before { transform: rotate(45deg) scale(1.5); }
        .gambar-kotak::after { transform: rotate(-45deg) scale(1.5); }
        
        .card h3 { margin: 0 0 5px 0; font-size: 16px; }
        .card p { margin: 0 0 15px 0; font-size: 12px; }
        .btn-lihat { display: block; border: 2px solid black; padding: 5px 15px; text-decoration: none; color: black; font-weight: bold; text-align: center; width: max-content; margin-left: auto; border-radius: 4px; box-shadow: 2px 2px 0px black; }
    </style>
</head>
<body>

    <h1>Nama Toko</h1>

    <div class="navbar">
        <a href="#" class="active">Home</a>
        <a href="#">Produk</a>
        <a href="#">Tentang</a>
        <a href="#">Login</a>
    </div>

    <div class="grid-container">
        @foreach ($produk as $item)
        <div class="card">
            <div class="gambar-kotak"></div> <h3>{{ $item->nama_produk }}</h3>
            <p>{{ $item->deskripsi_produk }}</p>
            <a href="#" class="btn-lihat">Lihat</a>
        </div>
        @endforeach
    </div>

</body>
</html>