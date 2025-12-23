<div class="modal fade" id="editmodal<?= $data['id']; ?>" tabindex="-1" aria-labelledby="editlabel<?= $data['id']; ?>" aria_hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="function/pengguna_update.php" method="POST">
                <div class="modal-header">
                    <h1 class="modal-title" id="editlabel<?= $data['id']; ?>">Edit Pengguna</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?= $data['username']; ?>">
                    </div>
                    <div class="mb-3">
                        <label>Hak Akses</label>
                        <select name="hak_akses" class="form-control">
                            <option value="admin" <?= $data['hak_akses']== 'admin' ? 'selected' : ''; ?>>admin</option> 
                            <option value="kasir" <?= $data['hak_akses']== 'kasir' ? 'selected' : ''; ?>>kasir</option>
                        </select>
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