
<?php
$id = (int) ($_GET["id"] ?? 0);
$user = $db->getUserById($id);

if (!$user) {
    echo '<div class="card"><h2>Data tidak ditemukan.</h2></div>';
    return;
}

$form = new Form();
$form->tambahField("nama", "Nama Lengkap", "text", $user["nama"]);
$form->tambahField("email", "Email", "email", $user["email"]);
?>

<div class="card">
    <h2>Ubah Data Pengguna</h2>

    <form method="POST">
        <?php $form->tampilkanForm(); ?>
    </form>

    <br>
    <a href="index.php?page=user">Kembali</a>
</div>
