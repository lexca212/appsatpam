<div>
    <div class="card card-primary">
        <form action="<?= base_url('surat/update/' . $surat->id) ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= $surat->foto ?>">
            <div class="card-body">
                <div class="form-group">
                    <label>Tanggal dan Jam</label>
                    <input type="datetime-local" name="tanggal" value="<?= $surat->tanggal ?>"
                        class="form-control">
                </div>
                <div class="form-group">
                    <label>Pengirim Surat</label>
                   <input type="text" name="pengirim_surat" value="<?= $surat->pengirim_surat ?>" class="form-control">
                </div>

                <div class="form-group">
                    <label>Tujuan Surat</label>
                    <input type="text" name="tujuan_surat" value="<?= $surat->tujuan_surat ?>"
                        class="form-control">
                </div>

                <label>Waktu Diterima</label>
                <input type="datetime-local" name="waktu_diterima" value="<?= $surat->waktu_diterima ?>" class="form-control">

                <label>Penerima</label>
                <input type="text" name="penerima" value="<?= $surat->penerima ?>" class="form-control">

                <label for="foto">Foto</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" name="foto" id="foto" class="custom-file-input"
                            onchange="tampilkanNamaFile()">
                        <label class="custom-file-label" id="nama-file">File lama: <?= $surat->foto ?></label>
                    </div>
                </div>

                <!-- Preview gambar lama -->
                <?php if ($surat->foto): ?>
                    <img src="<?= base_url('uploads/' . $surat->foto) ?>" width="150">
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
        const input = document.getElementById('foto');
        const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
        document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
    }
</script>