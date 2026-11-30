
<?php
$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $db->deleteUser($id);
}

header("Location: index.php?page=user&pesan=hapus");
exit;
?>
