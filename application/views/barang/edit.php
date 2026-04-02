<div class="container">
    <h2>Edit Barang</h2>

    <form action="<?= site_url('barang/update/'.$barang->id) ?>" method="post">
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="<?= $barang->nama_barang ?>">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $barang->stok ?>">
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $barang->harga ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= site_url('barang') ?>" class="btn btn-default">Kembali</a>
    </form>
</div>