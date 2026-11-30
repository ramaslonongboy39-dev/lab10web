
<?php
$form = new Form();
$form->tambahField("nama", "Nama Lengkap");
$form->tambahField("email", "Email", "email");
?>

<div class="card">
    <h2>Tambah Pengguna</h2>

    <form method="POST">
        <?php $form->tampilkanForm(); ?>
    </form>

    <br>
    <a href="index.php?page=user">Kembali</a>
</div>
