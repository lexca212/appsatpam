<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Data</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form role="form" action="<?= base_url('surat/simpan') ?>" enctype="multipart/form-data" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Tanggal dan Jam</label>
                    <input type="datetime-local" name="tanggal" value="" class="form-control"
                        placeholder="tanggale">
                </div>
                <div class="form-group">
                    <label for="">Pengirim Surat</label>
                    <input type="text" name="pengirim_surat" class="form-control">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Tujuan Surat</label>
                    <input type="text" name="tujuan_surat" class="form-control" placeholder="Asal Instansi">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Petugas Satpam</label>
                    <input type="text" value ="<?= $user ?>" name="petugas_satpam" class="form-control" placeholder="Nomor Hp" readonly>
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Penerima</label>
                    <input type="text" name="penerima" class="form-control" placeholder="Yang menerima surat">
                </div>
                 <div class="form-group">
                    <label for="">Waktu Diterima</label>
                    <input type="datetime-local" name="waktu_diterima" class="form-control" placeholder="waktu didistribusikan">
                </div>
    
                <div class="form-group">
                    <label for="foto">Foto Penerima</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="foto" id="foto"  onchange="tampilkanNamaFile()">
                            <label class="custom-file-label" for="foto" id="nama-file" style="margin-top: 5px; font-style: italic;"></label>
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
    const input = document.getElementById('foto');
    const namaFile = input.files[0]?.name || 'Belum ada file dipilih';
    document.getElementById('nama-file').textContent = `File dipilih: ${namaFile}`;
  }
</script>