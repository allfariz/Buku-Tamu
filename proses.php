<?php
require_once __DIR__ . "/koneksi.php";

if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    http_response_code(500);
    exit("Koneksi database tidak tersedia.");
}

$nama   = "";
$email  = "";
$pesan  = "";
$errors = [];

// Hanya jalankan proses jika form disubmit (metode POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_nama  = $_POST["nama"] ?? "";
    $raw_email = $_POST["email"] ?? "";
    $raw_pesan = $_POST["pesan"] ?? "";

    // 1. Validasi tipe data harus string
    if (!is_string($raw_nama) || !is_string($raw_email) || !is_string($raw_pesan)) {
        http_response_code(400);
        exit("Semua isian harus berupa teks.");
    }

    $nama  = trim($raw_nama);
    $email = trim($raw_email);
    $pesan = trim($raw_pesan);

    // 2. Validasi panjang dan format input
    if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
        $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
    }
    if (mb_strlen($email, "UTF-8") > 120 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = "Email belum valid atau terlalu panjang.";
    }
    if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
        $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
    }

    // 3. Simpan ke database HANYA JIKA tidak ada error
    if (empty($errors)) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO nama_tamu (nama, email, pesan) VALUES (?, ?, ?)");
        if (!$stmt) {
            http_response_code(500);
            exit("Gagal menyiapkan penyimpanan data: " . mysqli_error($koneksi));
        }
        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $pesan);
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            http_response_code(500);
            exit("Gagal menyimpan data: " . $error);
        }
        mysqli_stmt_close($stmt);

        header("Location: tambah_data.php");
        exit;
    } else {
        http_response_code(422);
    }
}
?>

<!doctype html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Respons Buku Tamu</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
 <?php if ($errors): ?>
 <h1>Periksa kembali isian</h1>
 <ul>
 <?php foreach ($errors as $error): ?>
 <li><?= htmlspecialchars($error,
 ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
 <?php endforeach; ?>
 </ul>
 <?php else: ?>
 <h1>Data berhasil diterima</h1>
 <p>Nama: <?= htmlspecialchars($nama,
 ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
 <p>Email: <?= htmlspecialchars($email,
 ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
 <h2>Pesan</h2>
 <p class="pesan"><?= htmlspecialchars($pesan,
 ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
 <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
 <?php endif; ?>
 <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>