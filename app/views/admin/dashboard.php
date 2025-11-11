<main>
    <h2>Dashboard Admin</h2>
    <p>Selamat datang, <strong><?= $_SESSION['nama']; ?></strong>!</p>

    <ul>
        <li><a href="index.php?page=home">Beranda</a></li>
        <li><a href="#">Kelola Tempat Wisata</a></li>
        <li><a href="#">Kelola Kategori</a></li>
        <li><a href="#">Kelola Galeri</a></li>
        <li><a href="#">Kelola Ulasan</a></li>
        <li><a href="index.php?page=logout">Logout</a></li>
    </ul>
</main>