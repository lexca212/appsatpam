<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('cctv/tambah_pantau'); ?>" class="btn btn-primary">Tambah Data</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>CCTV Aktif</th>
                    <th>CCTV Tidak Aktid</th>
                    <th>Keterangan</th>
                    <th>Petugas</th>
                    <th>Lokasi Mati</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pantau as $pn) { ?>
                    <tr>
                        <td><?= $pn->tanggal ?></td>
                        <td><?= $pn->cctv_aktif ?></td>
                        <td><?= $pn->cctv_mati ?></td>
                        <td><?= $pn->keterangan ?></td>
                        <td><?= $pn->petugas ?></td>
                        <td><?= $pn->lokasi_mati ?></td>
                        <td >
                            
                            <a href="<?= base_url('cctv/edit_pantau/' . $pn->id); ?>" class="btn btn-warning"><i
                                    class="fa fa-pen"></i></a>
                            <a href="<?= base_url('cctv/hapus_pantau/' . $pn->id); ?>" class="btn btn-danger"><i
                                    class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>