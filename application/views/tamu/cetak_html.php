<!DOCTYPE html>
<html>

<head>
    <title>Cetak Data Tamu</title>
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
    <h3><center>Laporan Kunjungan Tamu</center> </h3>
    <p>Periode: <?= $dari ?> s/d <?= $sampai ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama</th>
            <th>Instansi</th>
            <th>Tujuan</th>
            <th>keperluan</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Gambar</th>
        </tr>
        <?php $no = 1;
        foreach ($tamu as $t): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $t->tanggal ?></td>
                <td><?= $t->nama ?> </td>
                <td><?= $t->instansi ?></td>
                <td><?= $t->tujuan ?></td>
                <td><?= $t->keperluan ?></td>
                <td><?= $t->jam_masuk ?></td>
                <td><?= $t->jam_keluar ?></td>
                <td style="text-align : center;"><?php if ($t->foto_tamu): ?>
                        <img src="<?= base_url('uploads/' . $t->foto_tamu) ?>" alt="Foto" width="150">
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

                <img src="<?= base_url('rander/QRcode/' . 
                $this->session->userdata('nama')
                ) ?>" width="120">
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