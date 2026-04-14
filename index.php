<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>


<?php
//Function readData untuk membaca data
function readData()
{
    $file = "task.json"; //nama file penyimpanan 
    if (!file_exists($file)) { // Jika file belum ada,buat file baru dengan array kosong
        file_put_contents($file, json_encode([]));
    }

    // file_get_contents Baca isi file JSON
    $data = file_get_contents($file);

    // Mengubah object ke array json
    return json_decode($data, true);
}

// Fungsi untuk menyimpan data ke file JSON

function saveData($data)
{
    file_put_contents(
        "task.json", //file tujuan
        // encode mengubah array ke object  
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
    //jsonprettyprint digunakan agar string json jadi lebih rapi
    //JSON_UNESCAPED_SLASHES digunakan supaya tidak ada slash (/)jika tidak menggunakan slashes maka muncul (\/)
}
// Menyimpan error validasi
$errors = [];
// Jika tombol tambah ditekan maka akan
if (isset($_POST['tambah'])) {
    // Mengambil data dari form html
    $nama   = $_POST["nama"] ?? "";
    $gambar = $_POST["gambar"] ?? "";
    $deskripsi = $_POST["deskripsi"] ?? "";
    $kategori = $_POST["kategori"] ?? "";

    //Validasi input
    // Jika nama kosong maka akan muncul notif nama belum diisi
    if (empty($nama)) {
        $errors[] = "Nama Belum Diisi";
    }
    if (empty($deskripsi)) {
        $errors [] ="Deskripsi belum diisi";
    }

    //  Ambil ekstensi file dari URL
    $allowedExtensions = ['jpg']; // hanya jpg yang diperbolehkan
    $ext               = "";
    // Jika gambar tidak diisi maka muncul pesan gambar belum diisi
    if ($gambar == "") {
        $errors[] = "Gambar belum diisi";
    } elseif (!filter_var($gambar, FILTER_VALIDATE_URL)) { //Mengecek apakah data sesuai tipe /format 
        $errors[] = "Link gambar tidak valid"; //pesan link gambar belum diisi
    } else {

        $ext = strtolower(pathinfo(parse_url($gambar, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "Format gambar harus jpg";
        }
    }
    //Jika tidak ada error
    if (empty($errors)) {
        // Ambil data lama
        $data   = readData();
        //terus tambahkan data baru
        $data[] = [
            "id"     => time(), //id unik berdasarkan waktu
            "nama"   => $nama,
            "deskripsi" => $deskripsi,
            "gambar" => $gambar,
            "kategori" => $kategori
        ];
        //Simpan ke file json
        saveData($data);

        header("Location: index.php");
        exit;
    }
}
//Jika ada parameter hapus di url 
if (isset($_GET["hapus"])) {
    $id   = $_GET["hapus"]; // ambil id yang mau dihapus
    $data = readData(); //ambil semua data 
    //Filter data, hapus item dengan id yang sama
    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });
    // Simpan ulang data (reset index array)
    saveData(array_values($data));
    header("Location: index.php");
    exit;
}

//Ambil semua data untuk ditampilkan 
$data = readData();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8"> <!-- Mengatur encoding agar karakter terbaca dengan benar -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Agar tampilan responsive di HP -->
    <title>Mini Task Manager</title>

    <!-- Menggunakan Bootstrap untuk mempercantik tampilan tanpa CSS manual -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-5"> <!-- Container utama dengan padding -->
        <h1 class="mb-4">Mini Task Manager</h1> <!-- Judul halaman -->
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"> <!-- Tampilan alert warna merah -->
                <ul class="mb-0">

                    <!-- Loop semua error dan tampilkan -->
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>

                </ul>
            </div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">

                <!--  -->
                <form action="" method="post"> <!-- Data dikirim ke halaman yang sama -->

                    <!--  -->
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Tugas">
                    </div>

                    <div class="mb-3">
                        <textarea name="deskripsi" class="form-control" placeholder="Deskripsi Singkat"></textarea>
                    </div>

                    <!-- Input link gambar -->
                    <div class="mb-3">
                        <input type="text" name="gambar" class="form-control" placeholder="Link gambar (jpg)">
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <select name="kategori" class="form-select">
                            <option value="Sekolah">Sekolah</option>
                            <option value="Pribadi">Pribadi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <!-- Tombol simpan -->
                    <button type="submit" name="tambah" class="btn btn-success">Simpan</button>

                </form>
            </div>
        </div>

        <div class="text-center mb-3">

            <!-- Tombol filter berdasarkan status -->
            <!-- data-filter akan dibaca oleh JavaScript -->
            <button class="btn btn-primary filter-btn" data-filter="Semua">Semua</button>
            <button class="btn btn-primary filter-btn" data-filter="Sekolah">Sekolah</button>
            <button class="btn btn-primary filter-btn" data-filter="Pribadi">Pribadi</button>
            <button class="btn btn-primary filter-btn" data-filter="Lainnya">Lainnya</button>

        </div>
        <div class="row">
        <?php foreach ($data as $item) : ?>
            <div class="col-md-4 mb-4 card-item"
                data-kategori="<?= $item['kategori'] ?>">

                <div class="card h-100 shadow">

                    <!-- Menampilkan gambar -->
                    <img src="<?= $item["gambar"] ?>"
                        style="height: 200px; object-fit: cover;"
                        class="card-img-top">

                    <div class="card-body text-center">

                        <!-- Menampilkan data -->
                        <h4 class="card-title"><?= $item["nama"] ?> </h4>
                        <p class="card-title"><?= $item["deskripsi"] ?> </p>
                        <p><?= $item["kategori"] ?></p>

                        <!-- Tombol hapus -->
                        <a href="?hapus=<?= $item['id'] ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </a>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
            </div>
    </div>

   <script>

        // Ambil semua tombol filter
        document.querySelectorAll(".filter-btn").forEach((button) => {

            // Tambahkan event ketika tombol diklik
            button.addEventListener("click", function () {

                // Ambil kategori dari tombol (Semua Sekolah Pribadi Lainnya)
                let kategori = this.dataset.filter;

                // Ambil semua card siswa
                document.querySelectorAll(".card-item").forEach((card) => {

                    // Jika pilih "Semua" atau kategori cocok → tampilkan
                    if (kategori === "Semua" || card.dataset.kategori === kategori) {
                        card.style.display = "block";
                    } else {
                        // Jika tidak cocok → sembunyikan
                        card.style.display = "none";
                    }

                });

            });

        });

    </script>

</body>

</html>
        <!-- Login dulu Sebelum menamambahkan data form-->