<?php include __DIR__ . '../../../includes/config.php'; ?>
<?php include __DIR__ . '../../../includes/header.php'; ?>

    <?php
        
        $query = "
            SELECT pesanan.*, menu.nama_menu 
            FROM pesanan 
            JOIN menu ON menu.id_menu = pesanan.id_menu
        ";
        $stmt = $pdo->query($query);
        $datas= $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="card border-radius p-4">
        
        <div class="row align-items-center">
            <div class="col">
                <h1>List Data Pesanan</h1>
            </div>
            <div class="col text-end">
                <a href="/pages/pesanan/create.php" class="btn btn-outline-primary"> 
                    Tambah Data Pesanan
                </a>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col">
                <table class="table table-border table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Menu</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal Pesanan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php foreach ($datas as $key => $data) : ?>
                        <tr>
                            <td>
                                <?= $key + 1 ?>
                            </td>
                            <td>
                                <?= $data['nama_menu'] ?>
                            </td>
                            <td>
                                <?= $data['jumlah'] ?>
                            </td>
                            <td>
                                Rp<?= number_format($data['total_harga'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <?= $data["status"] ?>
                            </td>
                            <td>
                                <?= $data['tanggal_pesanan'] ?> 
                            </td>
                            <td class="text-center">
                                <a href="/pages/pesanan/edit.php?id_pesanan=<?= $data['id_pesanan'] ?>" class="btn btn-sm btn-outline-warning">Ubah</a>
                                <a href="/pages/pesanan/delete.php?id_pesanan=<?= $data['id_pesanan'] ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php include __DIR__ . '../../../includes/footer.php'; ?>
