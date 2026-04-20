<?php
$errors = [];
$data = [
    'nama' => 'Aqeela Qalista',
    'email' => 'aqeela@gmail.com',
    'telepon' => '081234567890',
    'alamat' => 'Jl. Mawar No. 123 Bandung',
    'jk' => 'Perempuan',
    'tgl_lahir' => '2010-05-10',
    'pekerjaan' => 'Mahasiswa'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    foreach ($data as $key => $value) {
        $data[$key] = $_POST[$key] ?? '';
    }

    // VALIDASI

    if (empty($data['nama'])) {
        $errors['nama'] = "Nama wajib diisi";
    } elseif (strlen($data['nama']) < 3) {
        $errors['nama'] = "Minimal 3 karakter";
    }

    if (empty($data['email'])) {
        $errors['email'] = "Email wajib diisi";
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
    }

    if (empty($data['telepon'])) {
        $errors['telepon'] = "Telepon wajib diisi";
    } elseif (!preg_match('/^08[0-9]{8,11}$/', $data['telepon'])) {
        $errors['telepon'] = "Format harus 08xxxxxxxxxx";
    }

    if (empty($data['alamat'])) {
        $errors['alamat'] = "Alamat wajib diisi";
    } elseif (strlen($data['alamat']) < 10) {
        $errors['alamat'] = "Minimal 10 karakter";
    }

    if (empty($data['jk'])) {
        $errors['jk'] = "Pilih jenis kelamin";
    }

    if (empty($data['tgl_lahir'])) {
        $errors['tgl_lahir'] = "Tanggal lahir wajib";
    } else {
        $umur = date_diff(date_create($data['tgl_lahir']), date_create('today'))->y;
        if ($umur < 10) {
            $errors['tgl_lahir'] = "Umur minimal 10 tahun";
        }
    }

    if (empty($data['pekerjaan'])) {
        $errors['pekerjaan'] = "Pilih pekerjaan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Form Anggota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Form Registrasi Anggota</h3>

<form method="POST">

<input type="text" name="nama"
class="form-control mb-2 <?= isset($errors['nama']) ? 'is-invalid':'' ?>"
value="<?= $data['nama'] ?>">
<div class="invalid-feedback"><?= $errors['nama'] ?? '' ?></div>

<input type="email" name="email"
class="form-control mb-2 <?= isset($errors['email']) ? 'is-invalid':'' ?>"
value="<?= $data['email'] ?>">
<div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>

<input type="text" name="telepon"
class="form-control mb-2 <?= isset($errors['telepon']) ? 'is-invalid':'' ?>"
value="<?= $data['telepon'] ?>">
<div class="invalid-feedback"><?= $errors['telepon'] ?? '' ?></div>

<textarea name="alamat"
class="form-control mb-2 <?= isset($errors['alamat']) ? 'is-invalid':'' ?>"><?= $data['alamat'] ?></textarea>
<div class="invalid-feedback"><?= $errors['alamat'] ?? '' ?></div>

<p>Jenis Kelamin:</p>
<input type="radio" name="jk" value="Laki-laki" <?= $data['jk']=='Laki-laki'?'checked':'' ?>> Laki-laki
<input type="radio" name="jk" value="Perempuan" <?= $data['jk']=='Perempuan'?'checked':'' ?>> Perempuan
<div class="text-danger"><?= $errors['jk'] ?? '' ?></div>

<input type="date" name="tgl_lahir"
class="form-control mt-2 <?= isset($errors['tgl_lahir']) ? 'is-invalid':'' ?>"
value="<?= $data['tgl_lahir'] ?>">
<div class="invalid-feedback"><?= $errors['tgl_lahir'] ?? '' ?></div>

<select name="pekerjaan"
class="form-control mt-2 <?= isset($errors['pekerjaan']) ? 'is-invalid':'' ?>">
<option value="">Pilih pekerjaan</option>
<option value="Pelajar" <?= $data['pekerjaan']=='Pelajar'?'selected':'' ?>>Pelajar</option>
<option value="Mahasiswa" <?= $data['pekerjaan']=='Mahasiswa'?'selected':'' ?>>Mahasiswa</option>
<option value="Pegawai" <?= $data['pekerjaan']=='Pegawai'?'selected':'' ?>>Pegawai</option>
<option value="Lainnya" <?= $data['pekerjaan']=='Lainnya'?'selected':'' ?>>Lainnya</option>
</select>
<div class="invalid-feedback"><?= $errors['pekerjaan'] ?? '' ?></div>

<button class="btn btn-primary mt-3">Daftar</button>
</form>

<?php if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)): ?>
<div class="card mt-4 p-3">
<h5>Data Berhasil Disimpan</h5>
<p>Nama: <?= $data['nama'] ?></p>
<p>Email: <?= $data['email'] ?></p>
<p>Telepon: <?= $data['telepon'] ?></p>
<p>Alamat: <?= $data['alamat'] ?></p>
<p>Jenis Kelamin: <?= $data['jk'] ?></p>
<p>Tanggal Lahir: <?= $data['tgl_lahir'] ?></p>
<p>Pekerjaan: <?= $data['pekerjaan'] ?></p>
</div>
<?php endif; ?>

</body>
</html>