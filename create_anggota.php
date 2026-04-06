<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']); 
    $email = mysqli_real_escape_string($koneksi, $_POST['email']); 
    $tanggal_daftar = mysqli_real_escape_string($koneksi, $_POST['tanggal_daftar']); 
    $status = mysqli_real_escape_string($koneksi, $_POST['status']); 
    
    $query = "INSERT INTO anggota (nama, email, tanggal_daftar, status) VALUES ('$nama', '$email', '$tanggal_daftar', '$status')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Anggota Berhasil Ditambahkan!'); window.location='anggota.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Tambah Anggota Baru</h2>
        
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
            <label>Nama: <input type="text" name="nama" required></label>
            <label>Email: <input type="email" name="email"></label>
            <label>Tanggal Daftar: <input type="date" name="tanggal_daftar" value="<?= date('Y-m-d'); ?>" required></label>
            <label>Status: 
                <select name="status">
                    <option value="Aktif">Aktif</option>
                    <option value="Non-Aktif">Non-Aktif</option>
                </select>
            </label>
            <button type="submit" name="simpan">Simpan Anggota</button>
        </form>
    </main>
</body>
</html>
