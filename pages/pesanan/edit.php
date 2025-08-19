<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php
if (isset($_GET['id_pesanan'])) {
    $id_pesanan = $_GET['id_pesanan'];

    // ambil data pesanan
    $query = "SELECT * FROM pesanan WHERE id_pesanan = :id_pesanan LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id_pesanan', $id_pesanan);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    // ambil daftar menu untuk dropdown
    $menuQuery = "SELECT * FROM menu";
    $menuStmt = $pdo->query($menuQuery);
    $menus = $menuStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="card border-radius p-4">
    <div class="row align-items-center">
        <div class="col">
            <h1>Edit Data Pesanan</h1>
        </div>
        <div class="col text-end">
            <a href="/pages/pesanan/" class="btn btn-sm btn-outline-secondary"> 
                Kembali
            </a>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="id_menu" class="form-label">Menu</label>
                    <select name="id_menu" id="id_menu" class="form-control" required>
                        <option value="">-- Pilih Menu --</option>
                        <?php foreach ($menus as $menu) : ?>
                            <option value="<?= $menu['id_menu'] ?>" 
                                <?= $menu['id_menu'] == $data['id_menu'] ? 'selected' : '' ?>>
                                <?= $menu['nama_menu'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" id="jumlah" required>
                </div>
                <div class="mb-3">
                    <label for="total_harga" class="form-label">Total Harga</label>
                    <input type="number" name="total_harga" value="<?= $data['total_harga'] ?>" class="form-control" id="total_harga" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <input type="text" name="status" value="" class="form-control" id="status">
                </div>
                <div class="mb-3">
                    <label for="tanggal_pesanan" class="form-label">Tanggal Transaksi</label>
                    <input type="date" name="tanggal_pesanan" class="form-control" id="tanggal_pesanan">
                </div>
                <div>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                    <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                </div>
            </form>

            <?php 
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id_menu = $_POST['id_menu'];
                $jumlah = $_POST['jumlah'];
                $total_harga = $_POST['total_harga'];                        
                $status = $_POST['status'];                        
                $tanggal_pesanan = $_POST['tanggal_pesanan'];                        

                $query = "UPDATE pesanan 
                          SET id_menu = :id_menu, jumlah = :jumlah, total_harga = :total_harga, status = :status, tanggal_pesanan = :tanggal_pesanan
                          WHERE id_pesanan = :id_pesanan";
                
                $stmt = $pdo->prepare($query);
                
                $stmt->bindParam(':id_pesanan', $id_pesanan);
                $stmt->bindParam(':id_menu', $id_menu);
                $stmt->bindParam(':jumlah', $jumlah);
                $stmt->bindParam(':total_harga', $total_harga);
                $stmt->bindParam(':status', $status);
                $stmt->bindParam(':tanggal_pesanan', $tanggal_pesanan);
                
                if ($stmt->execute()) {
                    echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/pesanan/index.php');</script>";
                } else {
                    echo "<script>alert('Data gagal diubah!');</script>";
                }
            }
            ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
