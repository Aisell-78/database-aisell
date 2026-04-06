<?php
include 'koneksi.php';

// Hapus Penulis
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM penulis WHERE id_penulis = $id");
    header("Location: edit_penulis.php");
    exit; 
}

// Update Penulis
if (isset($_POST['update'])) {
    $id    = (int)$_POST['id_penulis'];
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']); 
    $asal_negara = mysqli_real_escape_string($koneksi, $_POST['asal_negara']); 
    $query = "UPDATE penulis SET nama='$nama', asal_negara='$asal_negara' WHERE id_penulis=$id";
    mysqli_query($koneksi, $query);
    header("Location: edit_penulis.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM penulis");
?>

<!DOCTYPE html>
<html>
<head> 
    <title>Manajemen Penulis (Edit & Hapus)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Edit & Hapus Penulis</h2>
        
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
                    <th>Nama</th>
                    <th>Asal Negara</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?> 
                <tr>
                    <td><?= $no++; ?></td> 
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['asal_negara']); ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_penulis']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a> | 
                        <a href="?edit=<?= $row['id_penulis']; ?>">Edit</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <?php
        if (isset($_GET['edit'])):
            $id_edit = (int)$_GET['edit'];
            $edit_res = mysqli_query($koneksi, "SELECT * FROM penulis WHERE id_penulis = $id_edit");
            if ($edit_res && mysqli_num_rows($edit_res) > 0):
                $data_edit = mysqli_fetch_assoc($edit_res);
        ?>
        <hr>
        <article>
            <header><h3>Edit Penulis</h3></header>
            <form action="" method="POST">
                <input type="hidden" name="id_penulis" value="<?= $data_edit['id_penulis']; ?>">
                <label>Nama: <input type="text" name="nama" value="<?= htmlspecialchars($data_edit['nama']); ?>" required></label>
                <label>Asal Negara: <input type="text" name="asal_negara" value="<?= htmlspecialchars($data_edit['asal_negara']); ?>"></label>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="edit_penulis.php" role="button" class="secondary">Batal</a>
            </form>
        </article>
        <?php 
            endif;
        endif; 
        ?> 
    </main>
</body>
</html>
