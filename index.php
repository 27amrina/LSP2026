<?php
// ======================================================
// HEADER KOMENTAR (hanya penjelasan umum, tidak memengaruhi program)
// ======================================================

// Menyimpan nama file database sederhana (JSON) ke dalam variabel $file
// $file: string -> "inventory.json"
$file = 'inventory.json';

// Mengecek apakah file inventory.json belum ada di folder project
// file_exists($file) akan mengembalikan true jika file ada
if (!file_exists($file)) {

    // Jika file belum ada, buat file baru dan isi dengan JSON array kosong: []
    // file_put_contents(): menulis isi ke file (jika file belum ada -> dibuat)
    // json_encode([]): mengubah array kosong menjadi string JSON "[]"
    file_put_contents($file, json_encode([]));
}

// Membaca isi file JSON lalu mengubahnya menjadi array PHP
// file_get_contents($file): mengambil isi file sebagai string
// json_decode(..., true): ubah JSON string menjadi array associative (karena true)
// ?? [] : jika hasilnya null (gagal decode / file kosong) maka pakai array kosong
// $data: array -> berisi kumpulan item inventaris (Array of Objects)
$data = json_decode(file_get_contents($file), true) ?? [];

// =====================
// TAMBAH DATA
// =====================

// Mengecek apakah form dikirim dengan tombol bernama "tambah"
// isset($_POST['tambah']) true jika tombol tambah ditekan
if (isset($_POST['tambah'])) {

    // Mengambil input nama dari form, lalu trim spasi kiri-kanan
    // $_POST['nama']: data input "nama"
    // $nama: string -> nama perangkat
    $nama  = trim($_POST['nama']);

    // Mengambil input foto dari form, lalu trim spasi kiri-kanan
    // $_POST['foto']: data input URL foto
    // $foto: string -> URL foto perangkat
    $foto  = trim($_POST['foto']);

    // Mengambil kategori dari dropdown (PC/Laptop/Networking)
    // $kat: string -> kategori perangkat
    $kat   = $_POST['kategori'];

    // Mengambil status dari dropdown (Baik/Rusak)
    // $stat: string -> status perangkat
    $stat  = $_POST['status'];

    // =============================
    // VALIDASI INPUT (debugging)
    // =============================

    // Mengecek:
    // 1) $nama tidak kosong
    // 2) $foto harus diakhiri ".jpg" (case-insensitive)
    // strtolower($foto): ubah jadi huruf kecil agar .JPG tetap dianggap .jpg
    // str_ends_with(..., '.jpg'): memastikan string berakhir dengan ".jpg"
    if ($nama && str_ends_with(strtolower($foto), '.jpg')) {

        // Menambahkan data baru ke array $data
        // $data[] artinya menambah elemen baru di akhir array
        $data[] = [

            // Membuat id unik berdasarkan waktu sekarang (timestamp)
            // time(): menghasilkan angka detik saat ini, contoh 1700000000
            "id" => time(),

            // Menyimpan nama yang sudah diamankan dari karakter HTML berbahaya
            // htmlspecialchars(): mencegah injeksi script (XSS)
            "nama" => htmlspecialchars($nama),

            // Menyimpan URL foto yang juga diamankan
            "foto" => htmlspecialchars($foto),

            // Menyimpan kategori dari input dropdown
            "kategori" => $kat,

            // Menyimpan status dari input dropdown
            "status" => $stat
        ];

        // Menyimpan array $data menjadi JSON dan tulis ke file
        // JSON_PRETTY_PRINT: membuat JSON lebih rapi dan mudah dibaca
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

        // Redirect ke index.php agar halaman refresh dan form tidak resubmit saat reload
        header("Location: index.php");

        // Menghentikan eksekusi script agar tidak lanjut ke bawah
        exit;
    }

    // Jika validasi gagal, program tidak menambah data (diam saja)
    // (bisa ditingkatkan dengan pesan error, tapi saat ini belum ada)
}

// =====================
// HAPUS DATA
// =====================

// Mengecek apakah ada parameter ?hapus=ID pada URL
// $_GET['hapus'] berisi id yang ingin dihapus
if (isset($_GET['hapus'])) {

    // LOGIKA HAPUS:
    // 1) array_filter: menyaring data dan hanya menyisakan item yang ID-nya BUKAN yang dihapus
    // 2) fn($d) => ... : fungsi singkat, $d adalah 1 item data inventaris
    // 3) $d['id'] != $_GET['hapus']: jika id tidak sama, maka item dipertahankan
    // 4) array_values: merapikan index array agar urut lagi (0,1,2,...)
    $data = array_values(array_filter($data, fn($d) => $d['id'] != $_GET['hapus']));

    // Menyimpan hasil data setelah penghapusan ke file JSON
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // Redirect agar URL kembali bersih (tanpa ?hapus=...)
    header("Location: index.php");

    // Menghentikan eksekusi script
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <!-- Judul tab browser -->
    <title>Gallery Inventaris Perangkat</title>

    <!-- Memanggil CSS Bootstrap untuk mempermudah desain tampilan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<!-- Memberi warna background halaman (Bootstrap: bg-light) -->
<body class="bg-light">

<!-- Container Bootstrap agar tampilan rapi dan ada padding -->
<div class="container py-5">

    <!-- Judul halaman -->
    <h3 class="text-center mb-4">Gallery Inventaris Perangkat</h3>

    <!-- FORM INPUT DATA -->
    <!-- method="POST": data dikirim ke server lewat POST -->
    <form method="POST" class="row g-2 mb-4">

        <!-- Kolom input nama -->
        <div class="col-md-3">
            <!-- name="nama" -> akan dibaca di PHP sebagai $_POST['nama'] -->
            <input type="text" name="nama" class="form-control" placeholder="Nama Perangkat" required>
        </div>

        <!-- Kolom input foto -->
        <div class="col-md-3">
            <!-- name="foto" -> akan dibaca di PHP sebagai $_POST['foto'] -->
            <input type="text" name="foto" class="form-control" placeholder="URL Foto (.jpg)" required>
        </div>

        <!-- Dropdown kategori -->
        <div class="col-md-3">
            <!-- name="kategori" -> akan dibaca di PHP sebagai $_POST['kategori'] -->
            <select name="kategori" class="form-select">
                <option>PC</option>
                <option>Laptop</option>
                <option>Networking</option>
            </select>
        </div>

        <!-- Dropdown status -->
        <div class="col-md-2">
            <!-- name="status" -> akan dibaca di PHP sebagai $_POST['status'] -->
            <select name="status" class="form-select">
                <option>Baik</option>
                <option>Rusak</option>
            </select>
        </div>

        <!-- Tombol submit -->
        <div class="col-md-1">
            <!-- name="tambah" -> dipakai untuk cek isset($_POST['tambah']) -->
            <button name="tambah" class="btn btn-success w-100">+</button>
        </div>
    </form>

    <!-- FILTER KATEGORI (tanpa reload) -->
    <div class="text-center mb-4">

        <!-- Tombol ini punya data-k="Semua" untuk menampilkan semua -->
        <button type="button" class="btn btn-primary filter-btn active" data-k="Semua">Semua</button>

        <!-- Tombol filter PC -->
        <button type="button" class="btn btn-primary filter-btn" data-k="PC">PC</button>

        <!-- Tombol filter Laptop -->
        <button type="button" class="btn btn-primary filter-btn" data-k="Laptop">Laptop</button>

        <!-- Tombol filter Networking -->
        <button type="button" class="btn btn-primary filter-btn" data-k="Networking">Networking</button>
    </div>

    <!-- GALLERY (DAFTAR CARD) -->
    <div class="row">

        <?php if (empty($data)) : ?>
            <!-- Jika $data kosong, tampilkan tulisan -->
            <div class="text-center">Belum ada data.</div>
        <?php endif; ?>

        <?php foreach ($data as $d) : ?>
            <!-- LOOPING: menampilkan 1 card untuk setiap data -->
            <!-- data-k dipakai JS untuk filter berdasarkan kategori -->
            <div class="col-md-4 mb-4 item" data-k="<?= $d['kategori'] ?>">
                <div class="card h-100">

                    <!-- Menampilkan foto perangkat -->
                    <!-- src diambil dari $d['foto'] -->
                    <!-- onerror: jika gambar gagal dimuat, ganti ke placeholder -->
                    <img src="<?= $d['foto'] ?>" 
                         class="card-img-top" 
                         style="height:200px; object-fit:cover;"
                         onerror="this.src='https://via.placeholder.com/300x200?text=Image+Not+Found'">

                    <div class="card-body text-center">

                        <!-- Menampilkan nama perangkat -->
                        <h5><?= $d['nama'] ?></h5>

                        <!-- Menampilkan kategori -->
                        <span class="badge bg-info"><?= $d['kategori'] ?></span>

                        <!-- Menampilkan status dengan warna berbeda -->
                        <!-- Jika status Baik -> hijau, selain itu -> merah -->
                        <span class="badge <?= $d['status']=='Baik'?'bg-success':'bg-danger' ?>">
                            <?= $d['status'] ?>
                        </span>

                        <br><br>

                        <!-- Tombol hapus: mengirim id lewat URL ?hapus=ID -->
                        <!-- confirm(): menampilkan popup konfirmasi sebelum hapus -->
                        <a href="?hapus=<?= $d['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus data?')">
                           Hapus
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>

<script>
// Mengambil semua tombol filter berdasarkan class "filter-btn"
// btns: NodeList -> kumpulan tombol filter
const btns = document.querySelectorAll(".filter-btn");

// Mengambil semua item card berdasarkan class "item"
// items: NodeList -> kumpulan card perangkat
const items = document.querySelectorAll(".item");

// Melakukan perulangan pada semua tombol filter
btns.forEach(btn=>{

    // Memberi event klik pada setiap tombol
    btn.onclick = ()=>{

        // Menghapus class "active" dari semua tombol (reset tampilan tombol)
        btns.forEach(b=>b.classList.remove("active"));

        // Menambahkan class "active" pada tombol yang sedang dipilih
        btn.classList.add("active");

        // Mengambil nilai kategori dari data-k tombol, contoh: "PC"
        // k: string -> kategori yang dipilih user
        let k = btn.dataset.k;

        // Menampilkan / menyembunyikan card sesuai kategori
        items.forEach(i=>{

            // Jika "Semua" -> tampilkan semua card
            // Jika tidak, tampilkan hanya card yang kategori-nya sama
            i.style.display = (k==="Semua" || i.dataset.k===k) ? "" : "none";
        });
    }
});
</script>

</body>
</html>