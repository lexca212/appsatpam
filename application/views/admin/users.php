<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('admin/users/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>user</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($anggota as $a) { ?>
                    <tr>
                        <td><?= $a->user ?></td>
                        <td><?= $a->nama ?></td>
                        <td><?= $a->level ?></td>
                        <td >
        
                            <a href="<?= base_url('cctv/edit_data/' . $a->id); ?>" class="btn btn-warning"><i
                                    class="fa fa-pen"></i></a>
                            <a href="<?= base_url('cctv/hapus_data/' . $a->id); ?>" class="btn btn-danger"><i
                                    class="fa fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>