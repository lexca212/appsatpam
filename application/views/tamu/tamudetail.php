<div class="card">
    <div>
        <a href="<?= base_url('tamu'); ?>" class="btn btn-warning ">Kembali</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table class="table table-sm">
            <tbody>
                <tr>
                    <td>Tangal</td>
                    <td><?= $tamu->tanggal; ?></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td><?= $tamu->nama ?></td>
                </tr>
                <tr>
                    <td>Instansi</td>
                    <td><?= $tamu->instansi ?></td>
                </tr>
                <tr>
                    <td>No HP</td>
                    <td><?= $tamu->notelp ?></td>
                </tr>
                <tr>
                    <td>Tujuan</td>
                    <td><?= $tamu->tujuan ?></td>
                </tr>
                <tr>
                    <td>Keperluan</td>
                    <td><?= $tamu->keperluan ?></td>
                </tr>
                <tr>
                    <td>Jam Datang</td>
                    <td><?= $tamu->jam_masuk ?></td>
                </tr>
                <tr>
                    <td>Jam Pulang</td>
                    <td><?= $tamu->jam_keluar ?></td>
                </tr>
                <tr>
                    <td>Foto</td>
                    <td>
                        <img src="<?= base_url('uploads/' . $tamu->foto_tamu); ?>" alt="Fotone" width="100">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>