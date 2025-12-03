<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

// ambil list barang
$result = $mysqli->query("SELECT * FROM barang ORDER BY created_at DESC");
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Inventaris Barang</title>
    <style>
        /* ===== Reset ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

/* ===== Body ===== */
body {
    background: #f4f6f9;
    padding: 30px;
    color: #2d3436;
}

/* ===== Container ===== */
.container {
    max-width: 1000px;
    margin: auto;
    background: white;
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ===== Heading ===== */
h1 {
    margin-bottom: 15px;
    color: #34495e;
}

p {
    margin-bottom: 12px;
    font-size: 14px;
}

/* ===== Link Menu ===== */
.container a {
    text-decoration: none;
    color: #4e73df;
    font-weight: 600;
}

.container a:hover {
    color: #2748c3;
}

/* ===== Tabel ===== */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: #fff;
}

table th {
    background: #4e73df;
    color: white;
    padding: 12px;
    font-size: 14px;
}

table td {
    border-bottom: 1px solid #e0e0e0;
    padding: 10px;
    font-size: 14px;
}

/* Alternating row */
table tr:nth-child(even) {
    background: #f8f9fc;
}

/* Hover row */
table tr:hover {
    background: #eef1f7;
}

/* Aksi link */
td a {
    color: #16a085;
    font-weight: 600;
}

td a:hover {
    color: #0e6f60;
}

td span {
    font-weight: 600;
    color: #b2bec3;
}

/* Tombol kecil khusus pinjam/kembalikan (opsional) */
.btn-small {
    padding: 4px 7px;
    border-radius: 5px;
    color: white;
    font-size: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .container {
        padding: 20px;
    }

    table th,
    table td {
        font-size: 12px;
        padding: 8px;
    }
}

    </style>
    
</head>

<body>
    <div class="container">
        <h1>Inventaris Barang</h1>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['user_name']) ?> <br>

        </p>
        <p>
            <a href="barang_add.php">Tambah Barang</a> |
            <a href="transaksi.php">Lihat Transaksi</a> | <a href="logout.php">Logout</a>
        </p>

        <table border="1" cellpadding="6" cellspacing="0">
            <tr>

                <th>Kode</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah</th>
                <th>Tersedia</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>

                    <td><?= htmlspecialchars($row['kode']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= $row['tersedia'] ?></td>
                    <td><?= htmlspecialchars($row['lokasi']) ?></td>
                    <td>
                        <a href="barang_edit.php?id=<?= $row['id'] ?>">Edit</a> |
                        <a href="barang_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a> |
                        <?php if ($row['tersedia'] > 0): ?>
                            <a href="pinjam.php?id=<?= $row['id'] ?>">Pinjam</a>
                        <?php else: ?>
                            <span style="color:gray">Kosong</span>
                        <?php endif; ?>
                        <?php if ($row['jumlah'] > $row['tersedia']): ?>
                            | <a href="kembalikan.php?id=<?= $row['id'] ?>">Kembalikan</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>