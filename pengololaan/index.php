<?php
session_start();

if (!isset($_SESSION['inventaris'])) {
    $_SESSION['inventaris'] = [
        ["kode" => "INV-001", "nama" => "AC Split 1 PK", "kategori" => "AC", "merek" => "Daikin", "kondisi" => "Baik", "jumlah" => 10],
        ["kode" => "INV-002", "nama" => "Kasur Single", "kategori" => "Kasur", "merek" => "Informa", "kondisi" => "Baik", "jumlah" => 20],
        ["kode" => "INV-003", "nama" => "Lemari 2 Pintu", "kategori" => "Lemari", "merek" => "Olympic", "kondisi" => "Rusak Ringan", "jumlah" => 5],
        ["kode" => "INV-004", "nama" => "TV LED 32\"", "kategori" => "TV", "merek" => "Samsung", "kondisi" => "Baik", "jumlah" => 8]
    ];
}

if (isset($_POST['tambah'])) {
    $newItem = [
        "kode" => $_POST['kode'],
        "nama" => $_POST['nama'],
        "kategori" => $_POST['kategori'],
        "merek" => $_POST['merek'],
        "kondisi" => $_POST['kondisi'],
        "jumlah" => (int)$_POST['jumlah']
    ];
    $_SESSION['inventaris'][] = $newItem;
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['hapus'])) {
    $index = $_GET['hapus'];
    if (isset($_SESSION['inventaris'][$index])) {
        unset($_SESSION['inventaris'][$index]);
        // Merapikan ulang index array
        $_SESSION['inventaris'] = array_values($_SESSION['inventaris']);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$editData = null;
$editIndex = null;
if (isset($_GET['edit'])) {
    $editIndex = $_GET['edit'];
    if (isset($_SESSION['inventaris'][$editIndex])) {
        $editData = $_SESSION['inventaris'][$editIndex];
    }
}

// Simpan Perubahan Edit
if (isset($_POST['update'])) {
    $index = $_POST['index'];
    $_SESSION['inventaris'][$index] = [
        "kode" => $_POST['kode'],
        "nama" => $_POST['nama'],
        "kategori" => $_POST['kategori'],
        "merek" => $_POST['merek'],
        "kondisi" => $_POST['kondisi'],
        "jumlah" => (int)$_POST['jumlah']
    ];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Aset Kos - Tanpa Database</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f9f9f9; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 8px 15px; background-color: #007BFF; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background-color: #0056b3; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #bd2130; }
        .btn-warning { background-color: #ffc107; color: black; }
        .btn-warning:hover { background-color: #e0a800; }
    </style>
</head>
<body>

<div class="container">
    <h1>Inventaris Aset Kos</h1>
    <p>Pengelolaan master barang inventaris kelompok 7 individu (Tanpa Database)</p>

    <!-- Form Tambah / Edit Data -->
    <h3><?= $editData ? 'Edit Data Barang' : 'Tambah Barang Baru'; ?></h3>
    <form method="POST" action="">
        <?php if ($editData): ?>
            <input type="hidden" name="index" value="<?= $editIndex; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label>Kode Barang:</label>
            <input type="text" name="kode" value="<?= $editData['kode'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Nama Barang:</label>
            <input type="text" name="nama" value="<?= $editData['nama'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori:</label>
            <input type="text" name="kategori" value="<?= $editData['kategori'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Merek:</label>
            <input type="text" name="merek" value="<?= $editData['merek'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Kondisi:</label>
            <input type="text" name="kondisi" value="<?= $editData['kondisi'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label>Jumlah:</label>
            <input type="number" name="jumlah" value="<?= $editData['jumlah'] ?? ''; ?>" required>
        </div>

        <?php if ($editData): ?>
            <button type="submit" name="update" class="btn-warning">Simpan Perubahan</button>
            <a href="<?= $_SERVER['PHP_SELF']; ?>" style="margin-left: 10px; text-decoration: none; color: #555;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah Barang</button>
        <?php endif; ?>
    </form>

    <hr style="margin: 30px 0;">

    <!-- Tabel Data (READ) -->
    <h3>Daftar Inventaris</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($_SESSION['inventaris'])): ?>
                <?php foreach ($_SESSION['inventaris'] as $index => $item): ?>
                <tr>
                    <td><?= $index + 1; ?></td>
                    <td><?= htmlspecialchars($item['kode']); ?></td>
                    <td><?= htmlspecialchars($item['nama']); ?></td>
                    <td><?= htmlspecialchars($item['kategori']); ?></td>
                    <td><?= htmlspecialchars($item['merek']); ?></td>
                    <td><?= htmlspecialchars($item['kondisi']); ?></td>
                    <td><?= htmlspecialchars($item['jumlah']); ?></td>
                    <td>
                        <a href="?edit=<?= $index; ?>"><button type="button" class="btn-warning">Edit</button></a>
                        <a href="?hapus=<?= $index; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')"><button type="button" class="btn-danger">Hapus</button></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Belum ada data inventaris.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>