<?php
require 'koneksi.php';

$sql = "SELECT siswa.nis, siswa.nama_siswa, siswa.nilai, kelas.nama_kelas 
        FROM siswa 
        INNER JOIN kelas ON siswa.id_kelas = kelas.id_kelas 
        ORDER BY kelas.nama_kelas ASC, siswa.nilai DESC";

$stmt = $pdo->query($sql);
$data_siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
$jumlah_data = count($data_siswa);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nilai Praktik Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Daftar Nilai Praktik Siswa</h1>
    </header>

    <main>
        <p class="info-jumlah">Jumlah data: <?= $jumlah_data ?></p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($data_siswa as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                        <td><?= number_format($row['nilai'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; 2026 PAS Praktik RPL</p>
    </footer>
</body>
</html>