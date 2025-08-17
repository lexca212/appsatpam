<!DOCTYPE html>
<html>

<head>
    <title>Cetak Data Patroli</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>

<body>
    <h3>Laporan Patroli</h3>
    <p>Periode: <?= $dari ?> s/d <?= $sampai ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Shift</th>
            <th>Petugas Ruang</th>
            <th>Jam Patroli</th>
            <th>satpam</th>
            <th>Gambar</th>
        </tr>
        <?php $no = 1;
        foreach ($patroli as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p->tanggal_patroli ?></td>
                <td><?= $p->shift_patroli ?> </td>
                <td><?= $p->petugas_ruang_patroli ?></td>
                <td><?= $p->jam_patroli ?></td>
                <td><?= $p->satpam_patroli ?></td>
                <td><?php if ($p->foto_patroli): ?>
                        <img src="<?= base_url('uploads/' . $p->foto_patroli) ?>" alt="Foto" width="150">
                    <?php else: ?>
                        Tidak ada foto
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
     <br>
    <table>
        <tr>
            <td style="border: none; text-align: right;">
                <?php echo "Wonogiri" . " " . date('d/m/Y') ?>
            </td>
        </tr>
        <tr>
            <td style="border: none; text-align: right;">

                <img src="<?= base_url('rander/QRcode/'. $this->session->userdata('nama')) ?>" width="120">
            </td>
        </tr>
        <tr>
            <td style="border: none; text-align: right;">
                <?=
                $this->session->userdata('nama');
                ?>
            </td>
        </tr>

    </table>

    <br>
    <button onclick="window.print()">Cetak</button>
</body>

</html>