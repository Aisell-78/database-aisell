<?php
include 'koneksi.php';

// Hapus Anggota
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota = $id");
    header("Location: edit_anggota.php");
    exit; 
}

// Update Anggota
if (isset($_POST['update'])) {
    $id    = (int)$_POST['id_anggota'];
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']); 
    $email = mysqli_real_escape_string($koneksi, $_POST['email']); 
    $tanggal_daftar = mysqli_real_escape_string($koneksi, $_POST['tanggal_daftar']); 
    $status = mysqli_real_escape_string($koneksi, $_POST['status']); 
    
    $query = "UPDATE anggota SET nama='$nama', email='$email', tanggal_daftar='$tanggal_daftar', status='$status' WHERE id_anggota=$id";
    mysqli_query($koneksi, $query);
    header("Location: edit_anggota.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head> 
    <title>Manajemen Anggota (Edit & Hapus)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h2>Edit & Hapus Anggota</h2>
        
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
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?> 
                <tr>
                    <td><?= $no++; ?></td> 
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['tanggal_daftar']); ?></td>
                    <td><?= htmlspecialchars($row['status']); ?></td>
                    <td>
                        <a href="?hapus=<?= $row['id_anggota']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a> | 
                        <a href="?edit=<?= $row['id_anggota']; ?>">Edit</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

        <?php
        if (isset($_GET['edit'])):
            $id_edit = (int)$_GET['edit'];
            $edit_res = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = $id_edit");
            if ($edit_res && mysqli_num_rows($edit_res) > 0):
                $data_edit = mysqli_fetch_assoc($edit_res);
        ?>
        <hr>
        <article>
            <header><h3>Edit Anggota</h3></header>
            <form action="" method="POST">
                <input type="hidden" name="id_anggota" value="<?= $data_edit['id_anggota']; ?>">
                <label>Nama: <input type="text" name="nama" value="<?= htmlspecialchars($data_edit['nama']); ?>" required></label>
                <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($data_edit['email']); ?>"></label>
                <label>Tanggal Daftar: <input type="date" name="tanggal_daftar" value="<?= htmlspecialchars($data_edit['tanggal_daftar']); ?>" required></label>
                <label>Status: 
                    <select name="status">
                        <option value="Aktif" <?= $data_edit['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Non-Aktif" <?= $data_edit['status'] == 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                    </select>
                </label>
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="edit_anggota.php" role="button" class="secondary">Batal</a>
            </form>
        </article>
        <?php 
            endif;
        endif; 
        ?> 
    </main>
</body>
</html>
