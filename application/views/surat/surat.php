<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <a href="<?= base_url('surat/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tanggal dan Jam</th>
                    <th>Pengirim Surat</th>
                    <th>Tujuan Surat</th>
                    <th>Petugas Satpam</th>
                    <th>Penerima</th>
                    <th>Jam Dirterima</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($surat as $s) {?>
                <tr>
                    <td><?= $s->tanggal ?></td>
                    <td><?= $s->pengirim_surat ?></td>
                    <td><?= $s->tujuan_surat ?></td>
                    <td> <?= $s->petugas_satpam ?></td>
                    <td><?= $s->penerima?></td>
                    <td><?= $s->waktu_diterima?></td>
                    
                    <td>
                        <a href="<?= base_url('surat/detail/'.$s->id); ?>" class="btn btn-primary btn-sm"><i class="fa fa-bars fa-xs"></i></a>
                        <a href="<?= base_url('surat/edit/'.$s->id); ?>" class="btn btn-warning btn-sm"><i class="fa fa-pen fa-xs"></i></a>
                        <a href="<?= base_url('surat/hapus/'.$s->id); ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash fa-xs"></i></a>
                    </td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </div>
</div>