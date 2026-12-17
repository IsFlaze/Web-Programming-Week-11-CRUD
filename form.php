<?php
require __DIR__ . '/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$item = ['nama_konsumen'=>'', 'masuk'=>date('Y-m-d'), 'keluar'=>date('Y-m-d', strtotime('+3 days')), 'berat'=>'', 'kategori'=>'Normal', 'status'=>'Belum Diambil', 'diambil'=>'', 'harga_satuan'=>'4000'];
if ($id) {
    $statement = $pdo->prepare('SELECT * FROM transaksi WHERE id = ?');
    $statement->execute([$id]);
    $item = $statement->fetch();
    if (!$item) { http_response_code(404); exit('Transaksi tidak ditemukan.'); }
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
    $item = array_merge($item, $_POST);
    $nama = trim($_POST['nama_konsumen'] ?? '');
    $berat = filter_var($_POST['berat'] ?? null, FILTER_VALIDATE_INT);
    $harga = filter_var($_POST['harga_satuan'] ?? null, FILTER_VALIDATE_INT);
    $kategori = $_POST['kategori'] ?? '';
    $status = $_POST['status'] ?? '';
    if ($nama === '' || mb_strlen($nama) > 25) $errors[] = 'Nama pelanggan wajib diisi (maksimal 25 karakter).';
    if (!$berat || $berat < 1) $errors[] = 'Berat minimal 1 kg.';
    if (!$harga || $harga < 0) $errors[] = 'Harga per kg harus diisi dengan angka yang valid.';
    if (!in_array($kategori, ['Normal', 'Expert'], true)) $errors[] = 'Pilih kategori yang tersedia.';
    if (!in_array($status, ['Belum Diambil', 'Sudah Diambil'], true)) $errors[] = 'Pilih status yang tersedia.';
    foreach (['masuk', 'keluar'] as $tanggal) if (empty($_POST[$tanggal]) || !strtotime($_POST[$tanggal])) $errors[] = 'Tanggal masuk dan estimasi selesai wajib diisi.';
    if (!$errors) {
        $diambil = $status === 'Sudah Diambil' ? ($_POST['diambil'] ?: date('Y-m-d')) : null;
        $values = [$_POST['masuk'], $_POST['keluar'], $nama, $berat, $kategori, $status, $diambil, $harga, $berat * $harga];
        if ($id) {
            $statement = $pdo->prepare('UPDATE transaksi SET masuk=?, keluar=?, nama_konsumen=?, berat=?, kategori=?, status=?, diambil=?, harga_satuan=?, harga_total=? WHERE id=?');
            $statement->execute([...$values, $id]);
            $message = 'Transaksi berhasil diperbarui.';
        } else {
            $statement = $pdo->prepare('INSERT INTO transaksi (masuk, keluar, nama_konsumen, berat, kategori, status, diambil, harga_satuan, harga_total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $statement->execute($values);
            $message = 'Transaksi berhasil ditambahkan.';
        }
        header('Location: index.php?pesan=' . rawurlencode($message)); exit;
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $id ? 'Edit' : 'Tambah' ?> transaksi — LaundryCrafty</title><link rel="stylesheet" href="style.css"></head><body><main class="container narrow"><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">L</span><span>Laundry<span class="brand-light">Crafty</span><small>Manajemen laundry</small></span></a><a class="back-link" href="index.php">← Kembali</a></header><section class="intro"><p class="eyebrow">TRANSAKSI</p><h1><?= $id ? 'Edit transaksi' : 'Catat pesanan baru' ?></h1><p class="muted">Lengkapi detail pesanan pelanggan di bawah ini.</p></section><section class="panel form-panel">
<?php if ($errors): ?><div class="error-box"><strong>Periksa kembali:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="transaction-form"><input type="hidden" name="id" value="<?= (int) ($id ?? 0) ?>"><div class="form-grid"><label class="field field-wide">Nama pelanggan<input required maxlength="25" name="nama_konsumen" value="<?= e($item['nama_konsumen']) ?>" placeholder="Contoh: Siti Aminah"></label><label class="field">Tanggal masuk<input required type="date" name="masuk" value="<?= e($item['masuk']) ?>"></label><label class="field">Estimasi selesai<input required type="date" name="keluar" value="<?= e($item['keluar']) ?>"></label><label class="field">Berat (kg)<input required min="1" type="number" name="berat" value="<?= e((string) $item['berat']) ?>" placeholder="Contoh: 3"></label><label class="field">Kategori<select name="kategori"><option <?= $item['kategori']==='Normal'?'selected':'' ?>>Normal</option><option <?= $item['kategori']==='Expert'?'selected':'' ?>>Expert</option></select></label><label class="field">Harga per kg (Rp)<input required min="0" type="number" name="harga_satuan" value="<?= e((string) $item['harga_satuan']) ?>"></label><label class="field">Status<select name="status"><option <?= $item['status']==='Belum Diambil'?'selected':'' ?>>Belum Diambil</option><option <?= $item['status']==='Sudah Diambil'?'selected':'' ?>>Sudah Diambil</option></select></label><label class="field field-wide">Tanggal diambil <span class="optional">(opsional)</span><input type="date" name="diambil" value="<?= e($item['diambil']) ?>"></label></div><div class="form-actions"><a class="button button-secondary" href="index.php">Batal</a><button class="button button-primary" type="submit">Simpan transaksi</button></div></form></section><footer class="page-footer">LaundryCrafty <span>•</span> Sistem pencatatan transaksi</footer></main></body></html>
