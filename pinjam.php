<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die('Barang tidak ditemukan.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah = (int)$_POST['jumlah'];
    $catatan = trim($_POST['catatan']);

    if ($peminjam === '' || $jumlah <= 0) $error = 'Isi peminjam dan jumlah dengan benar.';
    elseif ($jumlah > $data['tersedia']) $error = 'Jumlah melebihi stok tersedia.';
    else {
        // transaksi insert
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isds', $id, $peminjam, $jumlah, $catatan); // note: 'd' untuk int juga bisa, tapi pakai i,s,i,s lebih tepat
        // adjust: fix bind types properly:
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);

        if ($stmt->execute()) {
            // kurangi tersedia
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">

    <title>Pinjam Barang</title>
    <style>
        /* ===== Container Form ===== */
.container form {
    margin-top: 15px;
}

label {
    font-weight: 600;
    font-size: 14px;
    color: #2c3e50;
}

input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 18px;
    font-size: 14px;
    border: 1px solid #dfe6e9;
    border-radius: 8px;
    resize: vertical;
    transition: 0.2s ease;
}

/* Fokus input */
input:focus,
textarea:focus {
    border-color: #4e73df;
    outline: none;
    box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.25);
}

/* Tombol Pinjam */
button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    background: #f6c23e; /* Kuning sesuai konsep "pinjam" */
    color: #2c3e50;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    margin-right: 8px;
    transition: 0.2s ease;
}

button:hover {
    background: #dda728;
}

/* Info stok tersedia */
.container p {
    font-size: 14px;
    margin-bottom: 8px;
    color: #444;
}

/* Link kembali */
.container a {
    text-decoration: none;
    color: #4e73df;
    font-weight: 600;
}

.container a:hover {
    text-decoration: underline;
}

/* Pesan error */
.error {
    background: #e74c3c;
    color: white;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Pinjam: <?= htmlspecialchars($data['nama']) ?></h2>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <p>Stok tersedia: <?= $data['tersedia'] ?></p>
        <form method="post">
            <label>Nama Peminjam</label><br>
            <input type="text" name="peminjam" required><br>
            <label>Jumlah</label><br>
            <input type="number" name="jumlah" value="1" min="1" max="<?= $data['tersedia'] ?>" required><br>
            <label>Catatan</label><br>
            <textarea name="catatan"></textarea><br><br>
            <button type="submit">Pinjam</button>
        </form>
        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>