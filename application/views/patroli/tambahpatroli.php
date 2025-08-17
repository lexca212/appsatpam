<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Data</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form role="form" action="<?= base_url('patroli/simpan') ?>" enctype="multipart/form-data" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Tanggal Patroli</label>
                    <input type="date" name="tanggal_patroli" value="<?php echo date('d/m/Y'); ?>" class="form-control"
                        placeholder="tanggale">
                </div>
                <div class="form-group">
                    <label for="">Shift</label>
                    <select name="shift_patroli" id="" class="form-control">
                        <option value="Pagi">Pagi</option>
                        <option value="Siang">Siang</option>
                        <option value="Malam">Malam</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Petugas Ruang</label>
                    <input type="text" name="petugas_ruang_patroli" class="form-control" placeholder="Petugasnya">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Jam Patroli</label>
                    <input type="time" name="jam_patroli" value="<?php date_default_timezone_set('Asia/Jakarta');
                    echo date("H:i:s"); ?>" class="form-control" placeholder="tanggale">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Satpam</label>
                    <input type="text" name="satpam_patroli" value="<?= $user ?>" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label for="foto_patroli">Gambar</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="foto_patroli" id="foto_patroli"  onchange="tampilkanNamaFile()">
                            <label class="custom-file-label" for="foto_patroli" id="nama-file" style="margin-top: 5px; font-style: italic;"></label>
                        </div>
                    
                    </div>
                </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    <!-- /.card -->
</div>
<script>
  function tampilkanNamaFile() {
    const input = document.getElementById('foto_patroli');
    const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
    document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
  }
</script>