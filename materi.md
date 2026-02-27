# **Tahap Coding Proyek “Gallery Inventaris Perangkat”**

## 0) Persiapan File

Buat folder proyek: `inventaris/`

Buat file:

`index.php`

(opsional) `inventory.json` → kalau tidak dibuat pun aman, karena nanti otomatis dibuat oleh PHP.

---

# 1) Tahap Coding: Siapkan Penyimpanan Data JSON (Backend)

📌 **Tujuan:** data inventaris bisa disimpan permanen.

Tambahkan di paling atas `index.php`:

```
<?php
$file = 'inventory.json';

if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents($file), true) ?? [];
?>
```

✅ Setelah tahap ini:

Kalau `inventory.json` belum ada → dibuat otomatis

`$data` berisi array data inventaris

---

# 2) Tahap Coding: Buat Logika Tambah Data (Form Handling + Validasi)

📌 **Tujuan:** ketika form dikirim, data masuk ke `$data` dan disimpan ke JSON.

Tambahkan setelah `$data`:

```
if (isset($_POST['tambah'])) {
    $nama  = trim($_POST['nama']);
    $foto  = trim($_POST['foto']);
    $kat   = $_POST['kategori'];
    $stat  = $_POST['status'];

    if ($nama && str_ends_with(strtolower($foto), '.jpg')) {
        $data[] = [
            "id" => time(),
            "nama" => htmlspecialchars($nama),
            "foto" => htmlspecialchars($foto),
            "kategori" => $kat,
            "status" => $stat
        ];

        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
        header("Location: index.php");
        exit;
    }
}
```

✅ Setelah tahap ini:

Submit form = tambah data baru

Validasi: nama harus ada dan foto harus `.jpg`

---

# 3) Tahap Coding: Buat Logika Hapus Data

📌 **Tujuan:** klik tombol hapus → data hilang dari JSON.

Tambahkan setelah bagian tambah:

```
if (isset($_GET['hapus'])) {
    $data = array_values(array_filter($data, fn($d) => $d['id'] != $_GET['hapus']));
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}
```

✅ Setelah tahap ini:

`?hapus=ID` akan menghapus item yang id-nya sesuai.

---

# 4) Tahap Coding: Buat Struktur HTML + Bootstrap

📌 **Tujuan:** tampilan rapi dan form mudah digunakan.

Setelah `?>` buat struktur dasar:

```
<!DOCTYPE html>
<html>
<head>
  <title>Gallery Inventaris Perangkat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h3 class="text-center mb-4">Gallery Inventaris Perangkat</h3>
</div>
</body>
</html>

```

✅ Setelah tahap ini:

Halaman tampil dengan Bootstrap.

---

# 5) Tahap Coding: Buat Form Input (Nama, Foto, Kategori, Status)

📌 **Tujuan:** siswa bisa input data.

Letakkan di dalam `<div class="container py-5">`:

```
<form method="POST" class="row g-2 mb-4">
  <div class="col-md-3">
    <input type="text" name="nama" class="form-control" placeholder="Nama Perangkat" required>
  </div>

  <div class="col-md-3">
    <input type="text" name="foto" class="form-control" placeholder="URL Foto (.jpg)" required>
  </div>

  <div class="col-md-3">
    <select name="kategori" class="form-select">
      <option>PC</option>
      <option>Laptop</option>
      <option>Networking</option>
    </select>
  </div>

  <div class="col-md-2">
    <select name="status" class="form-select">
      <option>Baik</option>
      <option>Rusak</option>
    </select>
  </div>

  <div class="col-md-1">
    <button name="tambah" class="btn btn-success w-100">+</button>
  </div>
</form>
```

✅ Setelah tahap ini:

Input sudah bisa digunakan untuk kirim data ke PHP.

---

# 6) Tahap Coding: Buat Tombol Filter Kategori

📌 **Tujuan:** ada tombol “Semua/PC/Laptop/Networking”.

Tambahkan setelah form:

```
<div class="text-center mb-4">
  <button type="button" class="btn btn-primary filter-btn active" data-k="Semua">Semua</button>
  <button type="button" class="btn btn-primary filter-btn" data-k="PC">PC</button>
  <button type="button" class="btn btn-primary filter-btn" data-k="Laptop">Laptop</button>
  <button type="button" class="btn btn-primary filter-btn" data-k="Networking">Networking</button>
</div>

```

✅ Setelah tahap ini:

Tombol filter siap dipakai JS (tapi belum berfungsi sebelum step JS).

---

# 7) Tahap Coding: Tampilkan Data dalam Gallery (Looping PHP)

📌 **Tujuan:** data ditampilkan sebagai card.

Tambahkan setelah tombol filter:

```
<div class="row">
  <?php if (empty($data)) : ?>
    <div class="text-center">Belum ada data.</div>
  <?php endif; ?>

  <?php foreach ($data as $d) : ?>
    <div class="col-md-4 mb-4 item" data-k="<?= $d['kategori'] ?>">
      <div class="card h-100">
        <img src="<?= $d['foto'] ?>" class="card-img-top"
             style="height:200px; object-fit:cover;"
             onerror="this.src='https://via.placeholder.com/300x200?text=Image+Not+Found'">

        <div class="card-body text-center">
          <h5><?= $d['nama'] ?></h5>
          <span class="badge bg-info"><?= $d['kategori'] ?></span>
          <span class="badge <?= $d['status']=='Baik'?'bg-success':'bg-danger' ?>">
            <?= $d['status'] ?>
          </span>
          <br><br>

          <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm"
             onclick="return confirm('Hapus data?')">Hapus</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
```

✅ Setelah tahap ini:

Data sudah tampil sebagai card

Gambar ada debug `onerror`

Tombol hapus bekerja

---

# 8) Tahap Coding: Buat JavaScript Filter Tanpa Reload (Event Listener)

📌 **Tujuan:** tombol filter bekerja.

Tambahkan sebelum `</body>`:

```
<script>
const btns = document.querySelectorAll(".filter-btn");
const items = document.querySelectorAll(".item");

btns.forEach(btn=>{
  btn.onclick = ()=>{
    btns.forEach(b=>b.classList.remove("active"));
    btn.classList.add("active");

    let k = btn.dataset.k;

    items.forEach(i=>{
      i.style.display = (k==="Semua" || i.dataset.k===k) ? "" : "none";
    });
  }
});
</script>
```

✅ Setelah tahap ini:

Filter sudah berfungsi tanpa reload.