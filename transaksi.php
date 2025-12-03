<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$sql = "SELECT t.*, b.nama AS nama_barang FROM transaksi t JOIN barang b ON t.barang_id = b.id ORDER BY t.tanggal DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaksi</title>
    <style>
        /* ===== Container umum ===== */
.container {
    max-width: 1000px;
    margin: 30px auto;
    background: white;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0px 5px 20px rgba(0, 0, 0, 0.08);
    animation: fadeIn 0.4s ease;
}

/* Animasi */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

h2 {
    color: #34495e;
    margin-bottom: 12px;
}

/* Link kembali */
.container a {
    text-decoration: none;
    color: #4e73df;
    font-weight: 600;
}

.container a:hover {
    color: #2e59d9;
    text-decoration: underline;
}

/* ===== TABEL ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #ffffff;
    overflow: hidden;
    border-radius: 8px;
}

table th {
    background: #4e73df;
    color: white;
    font-size: 14px;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 10px;
    font-size: 14px;
    border-bottom: 1px solid #ecf0f1;
}

/* Row alternate */
table tr:nth-child(even) {
    background: #f8f9fc;
}

/* Hover */
table tr:hover {
    background: #eef1f7;
}

/* Jenis pinjam/kembali warna khusus */
td:nth-child(4) {
    font-weight: 600;
}

td:nth-child(4):contains("pinjam") {
    color: #f6c23e;
}

td:nth-child(4):contains("kembali") {
    color: #1cc88a;
}

/* NOTE:
   selector :contains tidak didukung CSS standar,
   jika ingin pewarnaan otomatis, gunakan PHP.
*/

/* Responsive */
@media (max-width: 768px) {
    table th,
    table td {
        font-size: 12px;
        padding: 8px;
    }

    .container {
        padding: 20px;
    }
}

    </style>
</head>

<body>
    <div class="container">
        <h2>Daftar Transaksi</h2>
        <p><a href="index.php">Kembali</a></p>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Tanggal</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>

                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td><?= $row['jenis'] ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>