<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('mutasi/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
        <a href="<?= base_url('mutasi/filter'); ?>" class="btn btn-secondary">Cetak</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Dari Shift</th>
                    <th>ke Shift(s)</th>
                    <th>uraian</th>
                    
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($mutasi as $m) {?>
                <tr>
                    <td><?= $m->tanggal ?></td>
                    <td><?= $m->dari_shift ?></td>
                    <td><?= $m->ke_shift ?></td>
                    <td> <?= $m->uraian ?></td>
                 
                    <td style="text-align: center;">
                        <a href="<?= base_url('tamu/detail/'.$m->id); ?>" class="btn btn-primary btn-sm"><i class="fa fa-bars"></i></a>
                        <a href="<?= base_url('tamu/edit/'.$m->id); ?>" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
                        <a href="<?= base_url('tamu/delete/'.$m->id); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>