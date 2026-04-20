<?php
session_start();

// Data buku (minimal 10)
$buku_list = [
    ["kode"=>"B01","judul"=>"PHP Dasar","kategori"=>"Pemrograman","pengarang"=>"Andi","penerbit"=>"Erlangga","tahun"=>2020,"harga"=>50000,"stok"=>5],
    ["kode"=>"B02","judul"=>"HTML CSS","kategori"=>"Web","pengarang"=>"Budi","penerbit"=>"Gramedia","tahun"=>2019,"harga"=>40000,"stok"=>0],
    ["kode"=>"B03","judul"=>"JavaScript","kategori"=>"Web","pengarang"=>"Caca","penerbit"=>"Erlangga","tahun"=>2021,"harga"=>60000,"stok"=>3],
    ["kode"=>"B04","judul"=>"Python","kategori"=>"Pemrograman","pengarang"=>"Dedi","penerbit"=>"Gramedia","tahun"=>2018,"harga"=>70000,"stok"=>2],
    ["kode"=>"B05","judul"=>"AI Dasar","kategori"=>"AI","pengarang"=>"Eka","penerbit"=>"Informatika","tahun"=>2022,"harga"=>80000,"stok"=>1],
    ["kode"=>"B06","judul"=>"Laravel","kategori"=>"Web","pengarang"=>"Fajar","penerbit"=>"Erlangga","tahun"=>2021,"harga"=>75000,"stok"=>4],
    ["kode"=>"B07","judul"=>"C++","kategori"=>"Pemrograman","pengarang"=>"Gilang","penerbit"=>"Andi","tahun"=>2017,"harga"=>65000,"stok"=>0],
    ["kode"=>"B08","judul"=>"Data Mining","kategori"=>"AI","pengarang"=>"Hana","penerbit"=>"Informatika","tahun"=>2020,"harga"=>90000,"stok"=>2],
    ["kode"=>"B09","judul"=>"UI UX","kategori"=>"Desain","pengarang"=>"Intan","penerbit"=>"Gramedia","tahun"=>2023,"harga"=>55000,"stok"=>6],
    ["kode"=>"B10","judul"=>"Machine Learning","kategori"=>"AI","pengarang"=>"Joko","penerbit"=>"Erlangga","tahun"=>2022,"harga"=>95000,"stok"=>3],
];

// Ambil parameter GET
$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$min_harga = $_GET['min_harga'] ?? '';
$max_harga = $_GET['max_harga'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$status = $_GET['status'] ?? 'semua';
$sort = $_GET['sort'] ?? 'judul';
$page = $_GET['page'] ?? 1;

// simpan ke session (bonus)
$_SESSION['last_search'] = $_GET;

// Validasi
$errors = [];

if (!empty($min_harga) && !empty($max_harga)) {
    if ($min_harga > $max_harga) {
        $errors[] = "Harga minimum tidak boleh lebih besar dari harga maksimum";
    }
}

if (!empty($tahun) && ($tahun < 1900 || $tahun > date("Y"))) {
    $errors[] = "Tahun tidak valid";
}

// FILTER
$hasil = array_filter($buku_list, function($b) use ($keyword,$kategori,$min_harga,$max_harga,$tahun,$status){

    if ($keyword && stripos($b['judul'],$keyword) === false && stripos($b['pengarang'],$keyword) === false) return false;

    if ($kategori && $b['kategori'] != $kategori) return false;

    if ($min_harga && $b['harga'] < $min_harga) return false;
    if ($max_harga && $b['harga'] > $max_harga) return false;

    if ($tahun && $b['tahun'] != $tahun) return false;

    if ($status == "tersedia" && $b['stok'] <= 0) return false;
    if ($status == "habis" && $b['stok'] > 0) return false;

    return true;
});

// SORT
usort($hasil, function($a,$b) use ($sort){
    return $a[$sort] <=> $b[$sort];
});

// PAGINATION
$per_page = 10;
$total = count($hasil);
$total_page = ceil($total / $per_page);
$start = ($page - 1) * $per_page;
$hasil = array_slice($hasil, $start, $per_page);

// highlight keyword (bonus)
function highlight($text, $keyword) {
    if (!$keyword) return $text;
    return preg_replace("/($keyword)/i", "<mark>$1</mark>", $text);
}

// export CSV (bonus)
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="hasil_buku.csv"');

    $output = fopen("php://output", "w");
    fputcsv($output, ["Kode","Judul","Kategori","Pengarang","Tahun","Harga"]);

    foreach ($hasil as $b) {
        fputcsv($output, $b);
    }
    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pencarian Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Pencarian Buku</h3>

<?php foreach($errors as $e): ?>
<div class="alert alert-danger"><?= $e ?></div>
<?php endforeach; ?>

<form method="GET">
<input type="text" name="keyword" class="form-control mb-2" placeholder="Cari judul/pengarang" value="<?= $keyword ?>">

<select name="kategori" class="form-control mb-2">
<option value="">Semua</option>
<option <?= $kategori=='Web'?'selected':'' ?>>Web</option>
<option <?= $kategori=='Pemrograman'?'selected':'' ?>>Pemrograman</option>
<option <?= $kategori=='AI'?'selected':'' ?>>AI</option>
<option <?= $kategori=='Desain'?'selected':'' ?>>Desain</option>
</select>

<input type="number" name="min_harga" placeholder="Harga Min" class="form-control mb-2" value="<?= $min_harga ?>">
<input type="number" name="max_harga" placeholder="Harga Max" class="form-control mb-2" value="<?= $max_harga ?>">
<input type="number" name="tahun" placeholder="Tahun" class="form-control mb-2" value="<?= $tahun ?>">

Status:
<input type="radio" name="status" value="semua" <?= $status=='semua'?'checked':'' ?>> Semua
<input type="radio" name="status" value="tersedia" <?= $status=='tersedia'?'checked':'' ?>> Tersedia
<input type="radio" name="status" value="habis" <?= $status=='habis'?'checked':'' ?>> Habis

<br><br>

<select name="sort" class="form-control mb-2">
<option value="judul">Urut Judul</option>
<option value="harga">Urut Harga</option>
<option value="tahun">Urut Tahun</option>
</select>

<button class="btn btn-primary">Cari</button>
<a href="?export=1" class="btn btn-success">Export CSV</a>
</form>

<h5 class="mt-3">Total hasil: <?= $total ?></h5>

<table class="table table-bordered">
<tr>
<th>Kode</th>
<th>Judul</th>
<th>Kategori</th>
<th>Pengarang</th>
<th>Tahun</th>
<th>Harga</th>
<th>Status</th>
</tr>

<?php foreach($hasil as $b): ?>
<tr>
<td><?= $b['kode'] ?></td>
<td><?= highlight($b['judul'],$keyword) ?></td>
<td><?= $b['kategori'] ?></td>
<td><?= highlight($b['pengarang'],$keyword) ?></td>
<td><?= $b['tahun'] ?></td>
<td><?= $b['harga'] ?></td>
<td><?= $b['stok'] > 0 ? "Tersedia":"Habis" ?></td>
</tr>
<?php endforeach; ?>

</table>

<!-- PAGINATION -->
<?php for($i=1; $i <= $total_page; $i++): ?>
<a href="?page=<?= $i ?>" class="btn btn-sm btn-secondary"><?= $i ?></a>
<?php endfor; ?>

</body>
</html>