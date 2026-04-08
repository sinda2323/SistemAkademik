<?php
require_once "classes/Mahasiswa.php";
require_once "classes/Matakuliah.php";
require_once "classes/Nilai.php";
require_once "classes/KHS.php";

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$matkul = $_POST['matkul'];
$sks = $_POST['sks'];
$nilai = $_POST['nilai'];

$mhs = new Mahasiswa($nama, $nim);
$mk = new Matakuliah($matkul, $sks);
$nl = new Nilai($nilai);

$khs = new KHS();
$khs->tambahData($mk, $nl);

function hurufMutu($nilai){
    if ($nilai >= 85) return "A";
    elseif ($nilai >= 70) return "B";
    elseif ($nilai >= 60) return "C";
    elseif ($nilai >= 50) return "D";
    else return "E";
}

$total = $mk->getSks() * $nl->getBobot();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil KHS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Kartu Hasil Studi</h2>
    <p class="semester">SEMESTER GENAP 2025/2026</p>

    <div class="card">
        <p><b>NAMA:</b> <?= ucwords(strtolower($mhs->getNama())); ?></p>
        <p><b>NIM:</b> <?= $mhs->getNim(); ?></p>
        <p><b>JURUSAN:</b> Bisnis</p>
        <p><b>PRODI:</b> Bisnis Digital</p>
        <p><b>STATUS:</b> Aktif</p>
        <p><b>DOSEN:</b> Mas'ud Hermansyah S.Kom, M.Kom</p>
    </div>

    <table>
        <tr>
            <th>Mata Kuliah</th>
            <th>Nilai</th>
            <th>Huruf Mutu</th>
            <th>Angka Mutu</th>
            <th>SKS</th>
        </tr>
        <tr>
            <td><?= $mk->getNama(); ?></td>
            <td><?= $nl->getNilai(); ?></td>
            <td><?= hurufMutu($nl->getNilai()); ?></td>
            <td><?= $nl->getBobot(); ?></td>
            <td><?= $mk->getSks(); ?></td>
        </tr>
    </table>

    <div class="info-bawah">
        <p><b>SKS:</b> <?= $mk->getSks(); ?></p>
        <p><b>ANGKA MUTU:</b> <?= $nl->getBobot(); ?></p>
        <p><b>JUMLAH:</b> <?= $total; ?></p>
    </div>

    <div class="ipk-box">
        <div class="ipk-text">
            IPK: <?= number_format($khs->hitungIPK(),2); ?>
        </div>
    </div>

</div>

</body>
</html>