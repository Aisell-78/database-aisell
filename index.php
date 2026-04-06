<?php
require 'koneksi.php';

// Memperbarui query untuk melakukan JOIN antara tabel buku dan penulis
$result = mysqli_query(
    $koneksi,
    "SELECT buku.*, penulis.nama AS nama_penulis 
     FROM buku 
     LEFT JOIN penulis ON buku.id_penulis = penulis.id_penulis"
);
$no = 1;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Daftar Buku</h2>
        <!-- Navigasi Sederhana -->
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
        
        <table striped>
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= htmlspecialchars($row['nama_penulis'] ? $row['nama_penulis'] : '-'); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
