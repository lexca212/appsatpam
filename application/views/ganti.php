<div class="card card-primary">
    <div class="card-body">
    <form action="<?= base_url('rubah/rubah_passwd') ?>" method="post">
        <div class="form-group">
            <label for="password_lama">Password lama</label>
            <input type="password" class="form-control" name="password_lama" id="password_lama" placeholder="Ketikan Password Kamu Sebelumnya">
        </div>
        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Ketikan Password Baru Kamu">
        </div>
        <button class="btn btn-danger" type="submit">Ubah</button>
    </form>
    </div>
</div>