<div>
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Data</h3>
        </div>
        <!-- /.card-header -->
        <!-- form start -->
        <form role="form" action="<?= base_url('mutasi/simpan') ?>" enctype="multipart/form-data" method="post">
            <div class="card-body">
                <div class="form-group">
                    <label for="exampleInputEmail1">Tanggal</label>
                    <input type="date" name="tanggal" value="" class="form-control" placeholder="tanggale">
                </div>
                <div class="form-group">
                    <label for="">dari shift</label>
                    <input type="text" name="dari_shift" class="form-control">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Ke Shift</label>
                    <input type="text" name="ke_shift" class="form-control" placeholder="Asal Instansi">
                </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Uraian</label>
                    <input type="text" value="" name="uraian" class="form-control"
                        placeholder="">
                </div>
                <div class="form-group">
                    <label for="foto">Foto Penerima</label>
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="foto" id="foto"
                                onchange="tampilkanNamaFile()">
                            <label class="custom-file-label" for="foto" id="nama-file"
                                style="margin-top: 5px; font-style: italic;"></label>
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