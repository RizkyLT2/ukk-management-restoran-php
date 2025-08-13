<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_laporan'])) {
        $id_laporan = $_GET['id_laporan'];

        $query = "DELETE FROM laporan WHERE id_laporan = :id_laporan";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_laporan', $id_laporan);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/laporan/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>