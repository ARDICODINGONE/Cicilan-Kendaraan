<div class="modal fade" id="hapusmodal<?= $data['barang_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria_hidden="true">
    <div class="modal-dialog"> 
        <div class="modal-content">
            <form action="function/barang_delete.php" method="POST">
            <input type="hidden" name="barang_id" value="<?= $data['barang_id']; ?>">
            
                <div class="modal-header">
                    <h5 class="modal-title" id="hapuslabel<?= $data['barang_id']; ?>">Hapus Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            
                <div class="modal-body">
                     Apakahkamu ingin menghapus? <strong><?= $data['nama']; ?></strong>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>