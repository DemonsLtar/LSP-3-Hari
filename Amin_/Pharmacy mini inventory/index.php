<?php
    function readData() { //membaca data pada file obat.json
        $simpan = "obat.json"; //Menyimpan nama file JSON ke dalam variabel $simpan
        if (!file_exists($simpan)){ 
            // Jika File Belum Ada → Buat File Kosong
            file_put_contents($simpan, json_encode([])); //json_encode([]) (array ke object)
        }
        $data = file_get_contents($simpan); //file_get_contents(): Membaca seluruh isi file dan Mengembalikannya dalam bentuk string
        return json_decode($data, true); //json_decode() (object ke array) true artiny array bukan object
    }
    function saveData($data){ 
        file_put_contents( 
            "obat.json",
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) //`JSON_PRETTY_PRINT` Membuat JSON rapi.
        );
    }

    $error = []; //menampung error
    if (isset($_POST['plus'])){
        // Ambil semua nilai di dalam input
        $name = $_POST["name"];
        $deskripsi = $_POST["deskripsi"];
        $gambar = $_POST["gambar"];
        $kategori = $_POST["kategori"];
        
        
        // Validasi input nama
        if (empty($name)){
            $error[] = "ISI NAMA NAMA OBAT";
        }
        // Validasi input gambar
        if ($gambar == ""){
            $error[] = "ISI LINK GAMBARNYA";
        } else if (!filter_var($gambar, FILTER_VALIDATE_URL)){ // filter_var() memastikan: URL benar-benar valid (misalnya ada http/https).
            $error[] = "LINK GAMBAR KAGA VALID";
        } else {
            $allowedExtensions = ['jpg', 'png', 'svg'];
            $ext=strtolower(pathinfo(parse_url($gambar, PHP_URL_PATH),PATHINFO_EXTENSION)); // (parse_url(..., PHP_URL_PATH)) → ambil path URL. PATHINFO_EXTENSION → ambil ekstensi file.
            // Validasi ekstensi gambar
        if (!in_array($ext, $allowedExtensions)){ // !in_array() tidak ada nilai dalam array. digunakan untuk memeriksa apakah nilai $ext (ekstensi file) ada dalam array $allowedExtensions (daftar ekstensi yang diizinkan)
            $error[] = "LINK GAMBAR BUKAN JPG";
        }
        };
        
        // Jika tidak ada error, simpan data
        if (empty($error)){
            $data = readData();
            $data[] = [
                "id" => time(), // `time()` menghasilkan timestamp unik berdasarkan waktu saat ini, sehingga setiap buku yang ditambahkan akan memiliki ID yang berbeda.
                "name" => $name,
                "deskripsi" => $deskripsi,
                "gambar" => $gambar,
                "kategori" => $kategori,
                
            ];
            saveData($data);    // Simpan data ke file obat.json
             header("Location: index.php");
             exit;
        }
    }
    
    if(isset($_GET["hapus"])){ 
    $id=$_GET["hapus"]; // Mengambil nilai ID dari parameter "hapus" di URL.
    $data=readData(); // Membaca data dari file obat.json untuk mendapatkan daftar item saat ini.

    $data=array_filter($data,function($item)use($id){ //digunakan untuk menyaring elemen-elemen dalam array berdasarkan kondisi yg harus benar, jika salah akan dilewati.
        return $item["id"] != $id;
    });
    
    saveData($data);
    header("Location: index.php");
    exit;
}
$data=readData(); 
$editData = null;

if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    foreach ($data as $item) {
        if ($item['id'] == $id) {
            $editData = $item;
            break;
        }
    }
}
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST["name"];
    $deskripsi = $_POST["deskripsi"];
    $gambar = $_POST["gambar"];
    $kategori = $_POST["kategori"];

    // Validasi (boleh pakai yang sama)
    if (empty($name)) {
        $error[] = "ISI NAMA PROPERTINYA";
    }

    if ($gambar == "") {
        $error[] = "ISI LINK GAMBARNYA";
    } else if (!filter_var($gambar, FILTER_VALIDATE_URL)) {
        $error[] = "LINK GAMBAR KAGA VALID";
    }

    if (empty($error)) {
        $data = readData();

        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $item['name'] = $name;
                $item['deskripsi'] = $deskripsi;
                $item['gambar'] = $gambar;
                $item['kategori'] = $kategori;
            }
        }

        saveData($data);
        header("Location: index.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    
    <div class="container py-4">
        <div class="mb-4">
    </div>

        <div class="card mb-4">
            <div class="card-body">
                <h1 class="text-center">Pharmacy Inventory Manager</h1> 

            <?php if (!empty($error)) : ?> 
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($error as $errors) : ?> 
                            <li><?= $errors ?></li> 
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
                
                 <form action="" method="POST">
                    <?php if ($editData): ?>
                        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" value="<?= $editData['name'] ?? '' ?>"  placeholder="Nama Obat"/>
                    </div>

                    <div class="mb-3">
                        <textarea name="deskripsi" class="form-control" placeholder="Deskripsi singkat resep"><?= $editData['deskripsi'] ?? '' ?></textarea> <!-- Update-->
                    </div>

                    <div class="mb-3">
                        <input type="text" name="gambar" class="form-control" value="<?= $editData['gambar'] ?? '' ?>"  placeholder="URL Foto JPG"/> 
                    </div>
                    

                    <div class="row mb-3">
                    <div class="col">
                        <select name="kategori" class="form-select">
                            <option value="Tablet" <?= ($editData['kategori'] ?? '') == 'Tablet' ? 'selected' : '' ?>>Tablet</option>
                            <option value="Sirup" <?= ($editData['kategori'] ?? '') == 'Sirup' ? 'selected' : '' ?>>Sirup</option>
                            <option value="Vitamin" <?= ($editData['kategori'] ?? '') == 'Vitamin' ? 'selected' : '' ?>>Vitamin</option>
                            <option value="Alat Kesehatan" <?= ($editData['kategori'] ?? '') == 'Alat Kesehatan' ? 'selected' : '' ?>>Alat Kesehatan</option>
                        </select>
                    </div>
                    </div>

                    <button type="submit" name="<?= $editData ? 'update' : 'plus' ?>" class="btn btn-success w-100">
                        <?= $editData ? 'Update Obat' : 'Tambah Obat' ?>
                    </button>
                </form>
            </div>
            <div class="text-center mb-4">
                <button class="btn btn-primary filter-btn"data-filter="Semua">Semua</button> 
                <button class="btn btn-primary filter-btn"data-filter="Tablet">Tablet</button> 
                <button class="btn btn-primary filter-btn"data-filter="Sirup">Sirup</button> 
                <button class="btn btn-primary filter-btn"data-filter="Vitamin">Vitamin</button> 
                <button class="btn btn-primary filter-btn"data-filter="Alat Kesehatan">Alat Kesehatan</button> 
            </div>
        </div>

        <div class="row">

            <form method="GET" class="mb-3">
                <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari nama obat">
            </form>

            <?php foreach($data as $item) : ?>  
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item["kategori"] ?>"> 
                    <div class="card h-100 shadow-md">
                        <img src="<?= $item["gambar"] ?>"style="height:200px; object-fit: cover;"/> 

                        <div class="card-body text-center d-flex flex-column gap-2">
                            <h2 class="card-title"><?= $item["name"] ?></h2> 
                             <p class="card-text"><?= $item["deskripsi"] ?></p>
                                <button class="btn btn-warning"><?= $item["kategori"] ?></button>
                                <a href="?edit=<?= $item['id'] ?>" class="btn btn-sm btn-warning">
                                Edit
                                </a>
                                <a href="?hapus=<?=  $item['id'] ?>" class="btn btn-sm btn-danger" onclick ="return confirm('Yakin ingin menghapus?')"> 
                                    Hapus
                                </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>  
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <script>
            let activeKategori = "Semua";
            let keyword = "";

            function filterData() {
                document.querySelectorAll(".card-item").forEach((card) => {
                    let kategori = card.dataset.kategori;
                    let nama = card.querySelector(".card-title").innerText.toLowerCase();

                    let cokkategori = (activeKategori === "Semua" || kategori === activeKategori);
                    let cocokSearch = nama.includes(keyword);

                    if (cokkategori && cocokSearch) {
                        card.style.display = "block";
                    } else {
                        card.style.display = "none";
                    }
                });
            }

            document.querySelectorAll(".filter-btn").forEach((button) => {
                button.addEventListener("click", function() {
                    activeKategori = this.dataset.filter;
                    filterData();
                });
            });

            document.getElementById("searchInput").addEventListener("keyup", function() {
                keyword = this.value.toLowerCase();
                filterData();
            });
        </script>
    </body>
</html>