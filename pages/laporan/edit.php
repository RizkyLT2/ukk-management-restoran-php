<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_laporan'])) {
            $id_laporan = $_GET['id_laporan'];
            $query = "SELECT * FROM laporan where id_laporan = " . $id_laporan . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Laporan</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/laporan/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" class="form-control" id="tanggal">
                    </div>
                    <div class="mb-3">
                        <label for="total_pemasukan" class="form-label">Harga</label>
                        <input type="number" name="total_pemasukan" value="<?= $data['total_pemasukan'] ?>" class="form-control" id="total_pemasukan">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $nama_barang = $_POST['tanggal'];
                        $harga = $_POST['total_pemasukan'];

                        $query = "UPDATE laporan SET tanggal = :tanggal, total_pemasukan = :total_pemasukan";

                        $query .= " WHERE id_laporan = :id_laporan";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_laporan', $id_laporan);
                        $stmt->bindParam(':tanggal', $tanggal);
                        $stmt->bindParam(':total_pemasukan', $total_pemasukan);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/laporan/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>