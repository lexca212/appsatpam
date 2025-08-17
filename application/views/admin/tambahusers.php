<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Tambah Data</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form role="form" action="<?= base_url('admin/users/simpan') ;?>" method="post">
        <div class="card-body">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" placeholder="format : CAM-01" required>
            </div>
            <div class="form-group">
                <label for="user">Username</label>
                <input type="text" class="form-control" name="user" id="user" placeholder="Letak">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Letak">
            </div>
             <div class="form-group">
                <label for="level">Level</label>
                
                <select name="level" id="level" class="form-control">
                    <option value="koordinator">Koordinator</option>
                    <option value="anggota">Anggota</option>
                </select>
            </div>
            
            
        </div>
        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>