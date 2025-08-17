<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Data</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form role="form" action="<?= base_url('cctv/update_data/' . $cctv['id']); ?>" method="post">
        <div class="card-body">
            <div class="form-group">
                <label for="no_cctv">Nomor Camera</label>
                <input type="text" class="form-control" name="no_cctv" id="no_cctv"
                    value="<?= $cctv['no_cctv'] ;?>">
            </div>
            <div class="form-group">
                <label for="letak_cctv">Letak CCTV</label>
                <input type="text" class="form-control" value="<?= $cctv['letak_cctv']?>" name="letak_cctv" id="letak_cctv" placeholder="Letak">
            </div>
            <div class="form-group">
                <label for="kondisi">Kondisi</label>

                <select name="kondisi" id="kondisi" class="form-control">
                    <option <?= ($cctv['kondisi'] == 'Aktif') ? 'selected' : '' ?> value="Aktif">Aktif</option>
                    <option <?= ($cctv['kondisi'] == 'Mati') ? 'selected' : '' ?> value="Mati">Mati</option>
                </select>
            </div>


        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>