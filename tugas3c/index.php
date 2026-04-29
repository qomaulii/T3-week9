<?php
// manggil fle hitung sm data mahasiswa
require_once 'proses.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tabel Nilai Mahasiswa</title>
    <link rel="stylesheet" href="style.php">
</head>
<body>

    <div class="container">
        <h2>Tabel Nilai Akhir Mahasiswa</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Nilai UTS</th>
                    <th>Nilai UAS</th>
                    <th>Nilai Akhir (NA)</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($data_mahasiswa as $mhs): 
                    $na = $mhs->hitungNA();
                    $grade = $mhs->tentukanGrade();
                    
                    $class_warna = ($na < 60) ? 'kurang' : '';
                ?>
                    <tr class="<?= $class_warna ?>">
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($mhs->nim) ?></td>
                        <td><?= htmlspecialchars($mhs->nama) ?></td>
                        <td><?= $mhs->uts ?></td>
                        <td><?= $mhs->uas ?></td>
                        <td><strong><?= number_format($na, 2) ?></strong></td>
                        <td><strong><?= $grade ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="rata-rata">
            Rata-rata Kelas: <?= number_format($rata_rata_kelas, 2) ?>
        </div>
    </div>

</body>
</html>