<form action="<?= base_url('patroli/cetak') ?>" method="get" target="_blank">
  <label>Dari Tanggal:</label>
  <input type="date" name="dari" required>
  <label>Sampai Tanggal:</label>
  <input type="date" name="sampai" required>
  <button type="submit">Tampilkan</button>
</form>
