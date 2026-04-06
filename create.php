<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];
    $id_penulis = (int)$_POST['id_penulis'];

    $query = "INSERT INTO buku (judul, harga, stok, id_penulis) VALUES ('$judul', '$harga', '$stok', '$id_penulis')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

$penulis_result = mysqli_query($koneksi, "SELECT * FROM penulis");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Tambah Koleksi Buku Baru</h2>
        
        <nav>
            <ul>
                <li><strong>Perpustakaan</strong></li>
            </ul>
            <ul>
                <li>
                    <select aria-label="Menu Buku" onchange="if (this.value) window.location.href=this.value" style="width: auto; margin-bottom: 0;">
                        <option value="" disabled selected>Buku</option>
                        <option value="index.php">Lihat Buku</option>
                        <option value="create.php">Tambah Buku</option>
                        <option value="edit.php">Edit & Hapus Buku</option>
                    </select>
                </li>
                <li>
                    <select aria-label="Menu Penulis" onchange="if (this.value) window.location.href=this.value" style="width: auto; margin-bottom: 0;">
                        <option value="" disabled selected>Penulis</option>
                        <option value="penulis.php">Lihat Penulis</option>
                        <option value="create_penulis.php">Tambah Penulis</option>
                        <option value="edit_penulis.php">Edit & Hapus Penulis</option>
                    </select>
                </li>
                <li>
                    <select aria-label="Menu Anggota" onchange="if (this.value) window.location.href=this.value" style="width: auto; margin-bottom: 0;">
                        <option value="" disabled selected>Anggota</option>
                        <option value="anggota.php">Lihat Anggota</option>
                        <option value="create_anggota.php">Tambah Anggota</option>
                        <option value="edit_anggota.php">Edit & Hapus Anggota</option>
                    </select>
                </li>
            </ul>
        </nav>

        <form action="" method="POST">
            <label>Judul Buku: <input type="text" name="judul" required></label>
            <label>Harga: <input type="number" name="harga" required></label>
            <label>Stok: <input type="number" name="stok" required></label>
            <label>Penulis: 
                <select name="id_penulis" required>
                    <option value="">Pilih Penulis</option>
                    <?php while($p = mysqli_fetch_assoc($penulis_result)): ?>
                        <option value="<?= $p['id_penulis']; ?>"><?= htmlspecialchars($p['nama']); ?></option>
                    <?php endwhile; ?>
                </select>
            </label>
            <button type="submit" name="simpan">Simpan Buku</button>
        </form>
    </main>
</body>
</html>