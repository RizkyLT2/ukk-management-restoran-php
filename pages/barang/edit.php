<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_barang'])) {
            $id_barang = $_GET['id_barang'];
            $query = "SELECT * FROM barang where id_barang = " . $id_barang . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Barang</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/barang/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?= $data['nama_barang'] ?>" class="form-control" id="nama_barang">
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control" id="harga">
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $nama_barang = $_POST['nama_barang'];
                        $harga = $_POST['harga'];
                        $stok = $_POST['stok'];                        

                        $query = "UPDATE barang SET nama_barang = :nama_barang, harga = :harga";

                        $query .= " WHERE id_barang = :id_barang";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_barang', $id_barang);
                        $stmt->bindParam(':nama_barang', $nama_barang);
                        $stmt->bindParam(':harga', $harga);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/barang/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>