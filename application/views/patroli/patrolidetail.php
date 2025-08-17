<div class="">
<div class="card">
    <h3 class="card-title"></h3>
    <div class="">
        <a href="<?= base_url('patroli');?>" class="btn btn-warning text-start ms-0 " >Kembali</a>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table class="table table-sm">
            <tbody>
                <tr>
                    <td>Tangal Patroli</td>
                    <td><?= $patroli->tanggal_patroli ;?></td>
                </tr>
                <tr>
                    <td>Shift</td>
                    <td><?= $patroli->shift_patroli ?></td>
                </tr>
                <tr>
                    <td>Jam Patroli</td>
                    <td><?= $patroli->jam_patroli ?></td>
                </tr>
                <tr>
                    <td>Satpam</td>
                    <td><?= $patroli->satpam_patroli?></td>
                </tr>
                <tr>
                    <td>Petugas Ruang</td>
                    <td><?= $patroli->petugas_ruang_patroli ?></td>
                </tr>
                <tr>
                    <td>Foto</td>
                   
                    <td>
                        <img src="<?=base_url('uploads/'.$patroli->foto_patroli);?>" width="100">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
</div>