<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

<?php
// ambil semua data menu
$query = "SELECT * FROM menu";
$stmt = $pdo->query($query);
$dataMenu = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card p-4">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Tambah Data Pesanan</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="/pages/pesanan/" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="id_menu" class="form-label">Menu</label>
                    <select name="id_menu" id="id_menu" class="form-control" required>
                        <option selected disabled>-- pilih nama Menu --</option>
                        <?php foreach ($dataMenu as $menu) : ?>
                            <option value="<?= $menu['id_menu'] ?>"><?= $menu['nama_menu'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan Jumlah Barang" required>
                </div>
                <div class="mb-3">
                    <label for="total_harga" class="form-label">Total Harga</label>
                    <input type="number" name="total_harga" class="form-control" id="total_harga" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <input type="text" name="status" class="form-control" id="status" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_pesanan" class="form-label">Tanggal Pesanan</label>
                    <input type="date" name="tanggal_pesanan" class="form-control" id="tanggal_pesanan" required>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $id_menu        = $_POST['id_menu'];
        $jumlah         = $_POST['jumlah'];
        $total_harga    = $_POST['total_harga'];
        $status         = $_POST['status'];
        $tanggal        = $_POST['tanggal_pesanan'];

        $sql = "INSERT INTO pesanan (id_menu, jumlah, total_harga, status, tanggal_pesanan) 
                VALUES (:id_menu, :jumlah, :total_harga, :status, :tanggal_pesanan)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(':id_menu', $id_menu);
        $stmt->bindParam(':jumlah', $jumlah);
        $stmt->bindParam(':total_harga', $total_harga);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':tanggal_pesanan', $tanggal);

        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/pesanan/index.php');</script>";
        } else {
            echo "<pre>Query gagal!</pre>";
            print_r($stmt->errorInfo());
        }
    } catch (PDOException $e) {
        echo "PDO Error: " . $e->getMessage();
    }
}
?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
