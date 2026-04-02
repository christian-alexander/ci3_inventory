<div class="container">
    <h2>Tambah Barang</h2>

    <form action="<?= site_url('barang/simpan') ?>" method="post">
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control">
        </div>

        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= site_url('barang') ?>" class="btn btn-default">Kembali</a>
    </form>
</div>