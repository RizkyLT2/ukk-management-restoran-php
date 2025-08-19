<?php require __DIR__ . '/../../includes/config.php'; ?>
<?php include __DIR__ . '/../../includes/header.php'; ?>

    <?php
        
        if (isset($_GET['id_menu'])) {
            $id_menu = $_GET['id_menu'];
            $query = "SELECT * FROM menu where id_menu = " . $id_menu . " limit 1";
            $stmt = $pdo->query($query);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } 
    ?>

    <div class="card border-radius p-4">
        <!-- baris judul halaman dan tombol tambah -->
        <div class="row align-items-center">
            <div class="col">
                <h1>Edit Data Menu</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/menu/" class="btn btn-sm btn-outline-secondary"> 
                    Kembali
                </a>
            </div>
        </div>
        <!-- baris untuk tabel -->
        <div class="row mt-4">
            <div class="col">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu</label>
                        <input type="text" name="nama_menu" value="<?= $data['nama_menu'] ?>" class="form-control" id="nama_menu">
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control" id="harga">
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori">
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary btn-sm">Update</button>
                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                    </div>
                </form>

                <?php 
                    
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $nama_menu = $_POST['nama_menu'];
                        $harga = $_POST['harga'];
                        $kategori = $_POST['kategori'];                        

                        $query = "UPDATE menu SET nama_menu = :nama_menu, harga = :harga, kategori = :kategori";

                        $query .= " WHERE id_menu = :id_menu";
                        
                        $stmt = $pdo->prepare($query);
                        
                        $stmt->bindParam(':id_menu', $id_menu);
                        $stmt->bindParam(':nama_menu', $nama_menu);
                        $stmt->bindParam(':harga', $harga);
                        $stmt->bindParam(':kategori', $kategori);
                        
                        if ($stmt->execute()) {
                            echo "<script>alert('Data berhasil diubah!'); window.location.replace('/pages/menu/index.php');</script>";
                        } else {
                            echo "<script>alert('Data tidal berhasil ditambah!');</script>";
                        }
                    }
                
                ?>

            </div>
        </div>
    </div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>