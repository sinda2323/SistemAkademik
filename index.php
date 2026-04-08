<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input KHS</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<div class="container">

  <div class="header">
    <img src="logo.png" alt="Logo Kampus" class="logo">
    <h2>SISTEM INFORMASI AKADEMIK</h2>
    <h2>POLITEKNIK NEGERI JEMBER</h2>
    <p>Form Input Data Akademik</p>
  </div>

<form action="classes/KHS.php" method="POST">

<div class="grid">
  <div>
    <label>Nama</label>
    <input type="text" name="nama" required>
  </div>

  <div>
    <label>NIM</label>
    <input type="text" name="nim" required>
  </div>

  <div>
    <label>Prodi</label>
    <input type="text" name="prodi" value="Bisnis Digital" required>
    
  </div>

  <div>
    <label>Dosen Wali</label>
    <select name="dosen">
      <option>-- Pilih Dosen --</option>
      <option>Eka Yuniar S.Kom., MMSI</option>
      <option>Mas'ud Hermansyah S.Kom, M.Kom</option>
      <option>Lukman Hakim S.Kom., M.Kom</option>
      <option>Rizky Aditya Nugroho S.A.B., M.M.</option>
      <option>Imam Abrori S.E., M.M.</option>
    </select>
  </div>
</div>

<h3>Mata Kuliah</h3>

<div id="wrapper">
  <div class="row">
    <select name="matkul[]" onchange="setSks(this)">
      <option value="Pemrograman Berorientasi Objek" data-sks="4">Pemrograman Berorientasi Objek</option>
      <option value="Desain Grafis dan Multimedia" data-sks="4">Desain Grafis dan Multimedia</option>
      <option value="Kewarganegaraan" data-sks="2">Kewarganegaraan</option>
      <option value="Bahasa Indonesia" data-sks="2">Bahasa Indonesia</option>
      <option value="Intermediate English" data-sks="2">Intermediate English</option>
      <option value="Manajemen Pemasaran Digital" data-sks="2">Manajemen Pemasaran Digital</option> 
      <option value="Visualisasi Keputusan Bisnis" data-sks="4">Visualisasi Keputusan Bisnis</option>
    </select>

    <input type="number" name="sks[]" placeholder="SKS" readonly>
    <input type="number" name="nilai[]" placeholder="Nilai" required>
  </div>
</div>

<button type="button" onclick="tambah()">+ Tambah Mata Kuliah</button>
<button type="submit">Hitung KHS</button>

</form>
</div>

<script>
function setSks(select){
  let sks = select.options[select.selectedIndex].getAttribute('data-sks');
  select.parentElement.querySelector('input[name="sks[]"]').value = sks;
}

function tambah(){
  let wrapper = document.getElementById('wrapper');

  let div = document.createElement('div');
  div.classList.add('row');

  div.innerHTML = `
    <select name="matkul[]" onchange="setSks(this)">
      <option value="Pemrograman Berorientasi Objek" data-sks="4">Pemrograman Berorientasi Objek</option>
      <option value="Desain Grafis dan Multimedia" data-sks="4">Desain Grafis dan Multimedia</option>
      <option value="Kewarganegaraan" data-sks="2">Kewarganegaraan</option>
      <option value="Bahasa Indonesia" data-sks="2">Bahasa Indonesia</option>
      <option value="Intermediate English" data-sks="2">Intermediate English</option>
      <option value="Manajemen Pemasaran Digital" data-sks="2">Manajemen Pemasaran Digital</option> 
      <option value="Visualisasi Keputusan Bisnis" data-sks="4">Visualisasi Keputusan Bisnis</option>
    </select>

    <input type="number" name="sks[]" placeholder="SKS" readonly>
    <input type="number" name="nilai[]" placeholder="Nilai" required>
  `;

  wrapper.appendChild(div);
}
</script>

</body>
</html>