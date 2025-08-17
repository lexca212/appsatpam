<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('cctv/tambah_data'); ?>" class="btn btn-primary">Tambah Data</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Nomor Camera</th>
                    <th>Lokasi CCTV</th>
                    <th>Kondisi CCTV</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cctv as $c) { ?>
                    <tr>
                        <td><?= $c->no_cctv ?></td>
                        <td><?= $c->letak_cctv ?></td>
                        <td><?= $c->kondisi ?></td>
                        <td >
        
                            <a href="<?= base_url('cctv/edit_data/' . $c->id); ?>" class="btn btn-warning"><i
                                    class="fa fa-pen"></i></a>
                            <a href="<?= base_url('cctv/hapus_data/' . $c->id); ?>" class="btn btn-danger"><i
                                    class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>