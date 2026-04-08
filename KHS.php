<?php
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$prodi = $_POST['prodi'];
$dosen = $_POST['dosen'];

$matkul = $_POST['matkul'];
$sks = $_POST['sks'];
$nilai = $_POST['nilai'];

function getHuruf($nilai){
    if($nilai >= 85) return "A";
    elseif($nilai >= 75) return "AB";
    elseif($nilai >= 65) return "B";
    elseif($nilai >= 55) return "BC";
    elseif($nilai >= 45) return "C";
    elseif($nilai >= 35) return "D";
    else return "E";
}

function getBobot($huruf){
    switch($huruf){
        case "A": return 4;
        case "AB": return 3.5;
        case "B": return 3;
        case "BC": return 2.5;
        case "C": return 2;
        case "D": return 1;
        default: return 0;
    }
}

$totalSks = 0;
$totalMutu = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>KHS</title>

<style>
body{
    font-family: Times New Roman;
}

.container{
    width: 900px;
    margin: auto;
}


.header-khs{
    display: flex;
    align-items: center;
    gap: 20px;
}

.logo-khs{
    width: 120px;
}

.text-header{
    flex: 1;
    text-align: center;
}

.text-header h3, .text-header p{
    margin: 3px;
}


.judul{
    text-align: center;
    margin-top: 10px;
}


.info-table td{
    border:none;
    text-align:left;
    padding:3px 5px;
}

.label{
    width:150px;
    font-weight:bold;
}

.titik{
    width:10px;
}


table{
    width: 100%;
    border-collapse: collapse;
    margin-top:20px;
}

table, th, td{
    border:1px solid black;
}

th, td{
    padding:8px;
    text-align:center;
}

.ttd{
    margin-top:40px;
}

.ttd-box{
    text-align:center;
    margin-bottom:40px;
}

.btn-area{
    margin-top:30px;
    text-align:center;
}

.btn-kembali{
    text-decoration:none;
    margin-right:10px;
    color:#2e7d32;
    font-weight:bold;
}

.btn-print{
    padding:8px 15px;
    border:none;
    background:#1976d2;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

@media print{
    .btn-area{
        display:none;
    }

    @page{
        size:A4;
        margin:20mm;
    }

    .container{
        width:100%;
    }
}
</style>

</head>

<body>

<div class="container">

<!-- KOP -->
<div class="header-khs">
    <img src="../logo2.png" class="logo-khs">

    <div class="text-header">
        <h3>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
         <h3>Website : https://www.polije.ac.id E-mail: politeknik@polije.ac.id</h3>
        <p>Politeknik Negeri Jember</p>
    </div>
</div>

<hr>

<div class="judul">
    <h3>KARTU HASIL STUDI</h3>
    <h3>SEMESTER GENAP 2025/2026</h3>
</div>

<table class="info-table">
<tr>
    <td class="label">Nama</td><td class="titik">:</td><td><?= $nama ?></td>
</tr>
<tr>
    <td class="label">NIM</td><td class="titik">:</td><td><?= $nim ?></td>
</tr>
<tr>
    <td class="label">Program Studi</td><td class="titik">:</td><td><?= $prodi ?></td>
</tr>
<tr>
    <td class="label">Dosen Wali</td><td class="titik">:</td><td><?= $dosen ?></td>
</tr>
</table>

<!-- TABEL -->
<table>
<tr>
<th>No</th>
<th>Mata Kuliah</th>
<th>Huruf Mutu</th>
<th>Angka Mutu</th>
<th>SKS</th>
<th>Mutu</th>
</tr>

<?php
for($i=0; $i<count($matkul); $i++){
    $huruf = getHuruf($nilai[$i]);
    $bobot = getBobot($huruf);
    $mutu = $bobot * $sks[$i];

    $totalSks += $sks[$i];
    $totalMutu += $mutu;

    echo "<tr>
        <td>".($i+1)."</td>
        <td>{$matkul[$i]}</td>
        <td>$huruf</td>
        <td>$bobot</td>
        <td>{$sks[$i]}</td>
        <td>$mutu</td>
    </tr>";
}
?>

<tr>
<td colspan="4"><b>Jumlah</b></td>
<td><?= $totalSks ?></td>
<td><?= $totalMutu ?></td>
</tr>

<tr>
<td colspan="5"><b>IPK</b></td>
<td><?= number_format($totalMutu/$totalSks,2) ?></td>
</tr>
</table>

<div class="ttd">
    <div class="ttd-box">
        <p>Ketua Jurusan Bisnis</p>
        <br><br><br>
        <p><b>..........................................</b></p>
         <p><b>NIP.(....................................)            </b></p>
    </div>

    <div class="ttd-box">
        <p>Dosen Wali</p>
        <br><br><br>
        <p><b><?= $dosen ?></b></p>
        <p><b>NIP.(......................................)</b></p>
    </div>
</div>

<div class="btn-area">
    <a href="../index.html" class="btn-kembali">← Input Baru</a>
    <button onclick="window.print()" class="btn-print">Export PDF</button>
</div>

</div>

</body>
</html>