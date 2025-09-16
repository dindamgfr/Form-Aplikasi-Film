<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $result = $koneksi->query("SELECT poster FROM film WHERE id_film=$id");
    if ($result && $row = $result->fetch_assoc()) {
        $filePath = "poster/" . $row['poster'];
        if (!empty($row['poster']) && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    $koneksi->query("DELETE FROM film WHERE id_film=$id");
}

header("Location: index.php");
exit;
?>
