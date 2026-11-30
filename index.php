
<?php
$data = $db->getAllUsers();
?>

<div class="card">
    <h2>Data Pengguna</h2>
    <p>Daftar pengguna yang tersimpan di database.</p>

    <a href="index.php?page=tambah" class="btn">+ Tambah Pengguna</a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        if ($data && $data->num_rows > 0):
            while ($user = $data->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($user['nama']); ?></td>
            <td><?= htmlspecialchars($user['email']); ?></td>
            <td>
                <a class="btn btn-edit"
                   href="index.php?page=ubah&id=<?= $user['id']; ?>">
                    Ubah
                </a>

                <a class="btn btn-danger"
                   href="index.php?page=hapus&id=<?= $user['id']; ?>"
                   onclick="return confirm('Yakin ingin menghapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        <?php
            endwhile;
        else:
        ?>
        <tr>
            <td colspan="4">Belum ada data pengguna.</td>
        </tr>
        <?php endif; ?>
    </table>
</div>
