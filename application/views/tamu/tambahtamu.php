<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Data</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form role="form" action="<?= base_url('tamu/simpan') ?>" enctype="multipart/form-data" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Tanggal</label>
                    <input type="date" name="tanggal" value="<?php echo date('d/m/Y'); ?>" class="form-control"
                        placeholder="tanggale">
                </div>
                <div class="form-group">
                    <label for="">Nama Tamu</label>
                    <input type="text" name="nama" class="form-control">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Instansi</label>
                    <input type="text" name="instansi" class="form-control" placeholder="Asal Instansi">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Nomor Telepon</label>
                    <input type="text" name="notelp" class="form-control" placeholder="Nomor Hp">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Tujuan</label>
                    <input type="text" name="tujuan" class="form-control" placeholder="Unit / Orang yang dituju">
                </div>
                 <div class="form-group">
                    <label for="exampleInputEmail1">Keperluan</label>
                    <input type="text" name="keperluan" class="form-control" placeholder="Keperluan">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Jam Masuk</label>
                    <input type="time" name="jam_masuk" value="<?php date_default_timezone_set('Asia/Jakarta');
                    echo date("H:i:s"); ?>" class="form-control" placeholder="Jam Kedatangan Tamu">
                </div>
                 <div class="form-group">
                    <label for="exampleInputEmail1">Jam Keluar</label>
                    <input type="time" name="jam_keluar" class="form-control" placeholder="Jam Kepulangan Tamu">
                </div>
                <div class="form-group">
                    <label for="foto_tamu">Foto Tamu</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="foto_tamu" id="foto_tamu"  onchange="tampilkanNamaFile()" required>
                            <label class="custom-file-label" for="foto_tamu" id="nama-file" style="margin-top: 5px; font-style: italic;"></label>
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
    const input = document.getElementById('foto_tamu');
    const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
    document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
  }
</script>