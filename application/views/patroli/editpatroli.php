<div>
    <div class="card card-primary">
        <form action="<?= base_url('patroli/update/' . $patroli->id) ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= $patroli->foto_patroli ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>Tanggal Patroli</label>
                    <input type="date" name="tanggal_patroli" value="<?= $patroli->tanggal_patroli ?>"
                        class="form-control">
                </div>
                <div class="form-group">
                    <label>Shift</label>
                    <select name="shift_patroli" class="form-control">
                        <option <?= $patroli->shift_patroli == 'Pagi' ? 'selected' : '' ?> value="Pagi">Pagi</option>
                        <option <?= $patroli->shift_patroli == 'Siang' ? 'selected' : '' ?> value="Siang">Siang</option>
                        <option <?= $patroli->shift_patroli == 'Malam' ? 'selected' : '' ?> value="Malam">Malam</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Petugas Ruang</label>
                    <input type="text" name="petugas_ruang_patroli" value="<?= $patroli->petugas_ruang_patroli ?>"
                        class="form-control">
                </div>

                <label>Jam Patroli</label>
                <input type="time" name="jam_patroli" value="<?= $patroli->jam_patroli ?>" class="form-control">

                <label>Satpam</label>
                <input type="text" name="satpam_patroli" value="<?= $patroli->satpam_patroli ?>" class="form-control"
                    readonly>

                <label for="foto_patroli">Foto Patroli</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" name="foto_patroli" id="foto_patroli" class="custom-file-input"
                            onchange="tampilkanNamaFile()">
                        <label class="custom-file-label" id="nama-file">File lama: <?= $patroli->foto_patroli ?></label>
                    </div>
                </div>

                <!-- Preview gambar lama -->
                <?php if ($patroli->foto_patroli): ?>
                    <img src="<?= base_url('uploads/' . $patroli->foto_patroli) ?>" width="150">
                <?php endif; ?>
                <br>
                <div class="btn">
                    <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>


<script>
    function tampilkanNamaFile() {
        const input = document.getElementById('foto_patroli');
        const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
        document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
    }
</script>