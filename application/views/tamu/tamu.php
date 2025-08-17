<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('tamu/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
        <a href="<?= base_url('tamu/filter'); ?>" class="btn btn-primary">Cetak</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Instansi(s)</th>
                    <th>Notelp</th>
                    <th>Tujuan</th>
                    <th>Keperluan</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tamu as $t) {?>
                <tr>
                    <td><?= $t->tanggal ?></td>
                    <td><?= $t->nama ?></td>
                    <td><?= $t->instansi ?></td>
                    <td> <?= $t->notelp ?></td>
                    <td><?= $t->tujuan?></td>
                    <td><?= $t->keperluan?></td>
                    <td><?= $t->jam_masuk?></td>
                    <td><?=$t->jam_keluar ?></td>
                    <td style="text-align: center;">
                        <a href="<?= base_url('tamu/detail/'.$t->id); ?>" class="btn btn-primary btn-sm"><i class="fa fa-bars"></i></a>
                        <a href="<?= base_url('tamu/edit/'.$t->id); ?>" class="btn btn-warning btn-sm"><i class="fa fa-pen"></i></a>
                        <a href="<?= base_url('tamu/delete/'.$t->id); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>