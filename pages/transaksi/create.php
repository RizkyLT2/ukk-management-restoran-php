<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Tambah Data Transaksi</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="/pages/transaksi/" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Id Barang</label>
                        <input type="number" name="id_barang" class="form-control" id="id_barang" placeholder="Masukkan Id Barang">
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan Jumlah Barang">
                    </div>
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga</label>
                        <input type="number" name="total_harga" class="form-control" id="total_harga">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" class="form-control" id="tanggal_transaksi">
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

            date_default_timezone_set('Asia/Jakarta');

            $barang = $_POST['id_barang'];
            $jumlah = $_POST['jumlah'];
            $harga = $_POST['total_harga'];
            $transaksi = $_POST['tanggal_transaksi'];

            $sql = "INSERT INTO transaksi (id_barang, jumlah, total_harga, tanggal_transaksi) VALUES (:id_barang, :jumlah, :total_harga, :tanggal_transaksi)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':id_barang', $barang);
            $stmt->bindParam(':jumlah', $jumlah);
            $stmt->bindParam(':total_harga', $harga);
            $stmt->bindParam(':tanggal_transaksi', $transaksi);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/transaksi/index.php');</script>";
            } else {
                echo "Failed to create user.";
            }
        }
    ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>