<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Data</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form role="form" action="<?= base_url('cctv/update_pantau/' . $pantau->id); ?>" method="post">
        <div class="card-body">
            <div class="form-group">
                <label for="no_cctv">CCTV AKTIF</label>
                <input type="text" class="form-control" name="cctv_aktif" id="cctv_aktif"
                    value="<?= $pantau->cctv_aktif ;?>">
            </div>
            <div class="form-group">
                <label for="letak_cctv">CCTV Mati</label>
                <input type="text" class="form-control" value="<?= $pantau->cctv_mati ?>" name="cctv_mati" id="cctv_mati" placeholder="Yang mati">
            </div>
            <div class="form-group">
                <label for="lokasi_mati">Lokasi CCTV mati</label>
                <select name="lokasi_mati[]" multiple size="3" class="form-control" required>
                    <?php foreach ($cctv as $cctv): ?>
                        <option value="<?= $cctv->letak_cctv ?>" <?= in_array($cctv->letak_cctv, $lokasi_terpilih) ? 'selected' : '' ?>>
                            <?= $cctv->no_cctv ?> - <?= $cctv->letak_cctv ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br><small>Gunakan CTRL+Click untuk memilih lebih dari satu</small><br><br>

            </div>


        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>