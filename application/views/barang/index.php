<div class="container">
    <h2>Data Barang</h2>
    <a href="<?= site_url('barang/tambah') ?>" class="btn btn-primary">Tambah Barang</a>
    <br><br>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; foreach($barang as $b): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $b->nama_barang ?></td>
            <td><?= $b->stok ?></td>
            <td><?= $b->harga ?></td>
            <td>
                <a href="<?= site_url('barang/edit/'.$b->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= site_url('barang/delete/'.$b->id) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>