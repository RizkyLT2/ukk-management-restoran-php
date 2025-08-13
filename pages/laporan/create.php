<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <div class="card p-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2>Tambah Data Laporan</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="/pages/laporan/" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" id="tanggal" placeholder="Masukkan tanggal">
                    </div>
                    <div class="mb-3">
                        <label for="total_pemasukan" class="form-label">Total Pemasukan</label>
                        <input type="number" name="total_pemasukan" class="form-control" id="total_pemasukan" placeholder="Masukkan Total Pemasukan">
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

            $tanggal = $_POST['tanggal'];
            $total_pemasukan = $_POST['total_pemasukan'];

            $sql = "INSERT INTO laporan (tanggal, total_pemasukan) VALUES (:tanggal, :total_pemasukan)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':tanggal', $tanggal);
            $stmt->bindParam(':total_pemasukan', $total_pemasukan);
            
            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil ditambah!'); window.location.replace('/pages/laporan/index.php');</script>";
            } else {
                echo "Failed to create user.";
            }
        }
    ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>