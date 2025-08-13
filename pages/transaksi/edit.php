<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_transaksi'])) {
            $id_transaksi = $_GET['id_transaksi'];
            $query = "SELECT * FROM transaksi where id_transaksi = " . $id_transaksi . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Transaksi</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/transaksi/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Nama Siswa</label>
                        <input type="number" name="id_barang" value="<?= $data['id_barang'] ?>" class="form-control" id="id_barang" placeholder="Masukkan Id Barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" id="jumlah" placeholder="Masukkan Jumlah Barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_harga" class="form-label">Total Harga</label>
                        <input type="number" name="total_harga" value="<?= $data['total_harga'] ?>" class="form-control" id="total_harga" placeholder="Masukkan Jumlah Barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_transaksi" class="form-label">jumlah</label>
                        <input type="date" name="tanggal_transaksi" value="<?= $data['tanggal_transaksi'] ?>" class="form-control" id="tanggal_transaksi">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $id_barang = $_POST['id_barang'];
                        $jumlah = $_POST['jumlah'];
                        $total_harga = $_POST['total_harga'];                        
                        $tanggal_transaksi = $_POST['tanggal_transaksi'];                        

                        $query = "UPDATE transaksi SET id_barang = :id_barang, jumlah = :jumlah, total_harga = :total_harga, tanggal_transaksi = :tanggal_transaksi";

                        $query .= " WHERE id_transaksi = :id_transaksi";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_transaksi', $id_transaksi);
                        $stmt->bindParam(':id_barang', $id_barang);
                        $stmt->bindParam(':jumlah', $jumlah);
                        $stmt->bindParam(':total_harga', $total_harga);
                        $stmt->bindParam(':tanggal_transaksi', $tanggal_transaksi);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/transaksi/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>