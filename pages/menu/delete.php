<?php
    require __DIR__ . '/../../includes/config.php';

    if (isset($_GET['id_menu'])) {
        $id_menu = $_GET['id_menu'];

        $query = "DELETE FROM menu WHERE id_menu = :id_menu";
        $stmt = $pdo->prepare($query);
        
        $stmt->bindParam(':id_menu', $id_menu);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.replace('/pages/menu/index.php');</script>";
        } else {
            echo "<script>alert('Data tidal berhasil dihapus!');</script>";
        }
    }
?>