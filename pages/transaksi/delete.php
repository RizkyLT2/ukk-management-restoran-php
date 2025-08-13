<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_transaksi'])) {
        $id_transaksi = $_GET['id_transaksi'];

        $query = "DELETE FROM transaksi WHERE id_transaksi = :id_transaksi";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_transaksi', $id_transaksi);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/transaksi/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>