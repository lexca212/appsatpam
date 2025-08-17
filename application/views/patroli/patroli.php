<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <div class="">
            <a href="<?= base_url('patroli/tambah'); ?>" class="btn btn-primary">Tambah Data</a>
            <a href="<?= base_url('patroli/filter'); ?>" class="btn btn-secondary">Cetak Data</a>
        </div>
    </div>

    <!-- /.card-header -->
    <div class="card-body">
        <table id="tabel1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>no</th>
                    <th>Tanggal Patroli</th>
                    <th>Shift</th>
                    <th>Petugas Ruang</th>
                    <th>Jam Patroli</th>
                    <th>Satpam Patroli</th>
                    <th class="text-center">aksi</th>
                </tr>
            </thead>
            

        </table>
    </div>
</div>