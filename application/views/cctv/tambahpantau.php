<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Data</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form role="form" action="<?= base_url('cctv/simpan_pantau'); ?>" method="post">
        <div class="card-body">
             <div class="form-group">
                <label for="cctv_aktif">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" id="tanggal" placeholder="Tanggal">
            </div>
            <div class="form-group">
                <label for="cctv_aktif">CCTV Aktif</label>
                <input type="number" class="form-control" name="cctv_aktif" id="cctv_aktif" placeholder="jumlah">
            </div>
            <div class="form-group">
                <label for="cctv_mati">CCTV Mati</label>
                <input type="number" class="form-control" name="cctv_mati" id="cctv_mati" placeholder="Letak">
            </div>
            <div class="form-group">
                <label for="keterangan">keterangan</label>
                <input type="text" class="form-control" name="keterangan" id="keterangan">
            </div>
            <div class="form-group">
                <label for="petugas"></label>
                <input type="hidden" name="petugas" value="<?= $user ?>">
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