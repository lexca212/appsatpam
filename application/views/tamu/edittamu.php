<div>
    <div class="card card-primary">
        <form action="<?= base_url('tamu/update/' . $tamu->id) ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= $tamu->foto_tamu ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= $tamu->tanggal; ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label>Nama Tamu</label>
                    <input type="date" name="nama" value="<?= $tamu->nama; ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Instansi</label>
                    <input type="text" name="instansi" value="<?= $tamu->instansi ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label>No Telephone</label>
                    <input type="text" name="notelp" value="<?= $tamu->notelp ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label>Keperluan</label>
                    <input type="text" name="keperluan" value="<?= $tamu->keperluan ?>" class="form-control">
                </div>

                <label>Jam Masuk</label>
                <input type="time" name="jam_masuk" value="<?= $tamu->jam_masuk ?>" class="form-control">
                <label>Jam Keluar</label>
                <input type="time" name="jam_keluar" value="<?= $tamu->jam_keluar ?>" class="form-control">

                

                <label for="foto_tamu">Foto Patroli</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" name="foto_tamu" id="foto_tamu" class="custom-file-input"
                            onchange="tampilkanNamaFile()">
                        <label class="custom-file-label" id="nama-file">File lama: <?= $tamu->foto_tamu ?></label>
                    </div>
                </div>

                <!-- Preview gambar lama -->
                <?php if ($tamu->foto_tamu): ?>
                    <img src="<?= base_url('uploads/' . $tamu->foto_tamu) ?>" width="150">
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
        const input = document.getElementById('foto_tamu');
        const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
        document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
    }
</script>