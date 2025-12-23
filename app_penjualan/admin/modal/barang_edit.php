<div class="modal fade" id="editbarang<?= $data['barang_id']; ?>" tabindex="-1" aria-labelledby="editlabel<?= $data['barang_id']; ?>" aria_hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="function/barang_update.php" method="POST">
                <div class="modal-header">
                    <h1 class="modal-title" id="editlabel<?= $data['barang_id']; ?>">Edit Pengguna</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                <div class="mb-3">
                        <label class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="barang_id" name="barang_id" value="<?= $data['barang_id'];?>" placeholder="Contoh: BR001" required readonly>
                    </div>
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" class="form-control" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">deskripsi</label>
                        <input type="text" class="form-control" id="deskripsi" name="deskripsi" value="<?= $data['deskripsi']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="text" class="form-control" id="harga" name="harga" value="<?= $data['harga']; ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="text" class="form-control" id="stok" name="stok" value="<?= $data['stok']; ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>