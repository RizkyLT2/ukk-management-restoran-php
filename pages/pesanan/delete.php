<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_pesanan'])) {
        $id_pesanan = $_GET['id_pesanan'];

        $query = "DELETE FROM pesanan WHERE id_pesanan = :id_pesanan";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_pesanan', $id_pesanan);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/pesanan/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>