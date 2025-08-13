<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_barang'])) {
        $id_barang = $_GET['id_barang'];

        $query = "DELETE FROM barang WHERE id_barang = :id_barang";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_barang', $id_barang);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/barang/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>