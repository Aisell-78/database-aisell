<?php
include 'koneksi.php';


if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = $id");
    header("Location: edit.php");
    exit; 
}


if (isset($_POST['update'])) {
    $id     = (int)$_POST['id_buku'];

    $judul  = mysqli_real_escape_string($koneksi, $_POST['judul']); 
    $harga  = (int)$_POST['harga'];
    $stok   = (int)$_POST['stok'];


    $query = "UPDATE buku SET judul='$judul', harga='$harga', stok='$stok' WHERE id_buku=$id";
    mysqli_query($koneksi, $query);
    header("Location: edit.php");
    exit;
}


$result = mysqli_query($koneksi, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Buku (CRUD)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Manajemen Koleksi Buku</h2>
        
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
                    <th>No</th>
                    <th>Judul</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
        
            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?> <tr>
                <td><?= $no++; ?></td> <td><?= htmlspecialchars($row['judul']); ?></td>
                <td>Rp <?= number_format($row['harga']); ?></td>
                <td>
                    <a href="?hapus=<?= $row['id_buku']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a> | 
                    <a href="?edit=<?= $row['id_buku']; ?>">Edit</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    <?php
    if (isset($_GET['edit'])):
        $id_edit = (int)$_GET['edit'];
        $edit_res = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku = $id_edit");
        $data_edit = mysqli_fetch_assoc($edit_res);
    ?>
    <hr>
    <h3>Edit Buku: <?= $data_edit['judul']; ?></h3>
        <form action="" method="POST">
            <input type="hidden" name="id_buku" value="<?= $data_edit['id_buku']; ?>">
            
            <label>Judul: <input type="text" name="judul" value="<?= htmlspecialchars($data_edit['judul']); ?>"></label>
            <label>Harga: <input type="number" name="harga" value="<?= htmlspecialchars($data_edit['harga']); ?>"></label>
            <label>Stok: <input type="number" name="stok" value="<?= htmlspecialchars($data_edit['stok']); ?>"></label>
            
            <button type="submit" name="update">Simpan Perubahan</button>
            <a href="edit.php" role="button" class="secondary">Batal</a>
        </form>
        <?php endif; ?> 
    </main>
</body>
</html>