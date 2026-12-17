<?php
require __DIR__ . '/config.php';

$search = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$sql = 'SELECT * FROM transaksi WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (nama_konsumen LIKE :nama OR kategori LIKE :kategori)';
    $params['nama'] = "%{$search}%";
    $params['kategori'] = "%{$search}%";
}
if (in_array($status, ['Belum Diambil', 'Sudah Diambil'], true)) {
    $sql .= ' AND status = :status';
    $params['status'] = $status;
}
$sql .= ' ORDER BY masuk DESC, id DESC';
$statement = $pdo->prepare($sql);
$statement->execute($params);
$transaksi = $statement->fetchAll();
$jumlah = (int) $pdo->query('SELECT COUNT(*) FROM transaksi')->fetchColumn();
$belumDiambil = (int) $pdo->query("SELECT COUNT(*) FROM transaksi WHERE status = 'Belum Diambil'")->fetchColumn();
$totalOmzet = (int) $pdo->query('SELECT COALESCE(SUM(harga_total), 0) FROM transaksi')->fetchColumn();
$pesan = $_GET['pesan'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LaundryCrafty — Transaksi</title><link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
  <header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">L</span><span>Laundry<span class="brand-light">Crafty</span><small>Manajemen laundry</small></span></a><a class="button button-primary" href="form.php">＋ Transaksi baru</a></header>
  <section class="intro"><p class="eyebrow">DASHBOARD</p><h1>Kelola transaksi laundry</h1><p class="muted">Pantau pesanan dan status cucian pelanggan di satu tempat.</p></section>
  <?php if ($pesan !== ''): ?><div class="notice"><?= e($pesan) ?></div><?php endif; ?>
  <section class="stats" aria-label="Ringkasan transaksi">
    <article class="stat"><span class="stat-icon blue">▤</span><div><p>Total transaksi</p><strong><?= number_format($jumlah, 0, ',', '.') ?></strong></div></article>
    <article class="stat"><span class="stat-icon amber">◷</span><div><p>Belum diambil</p><strong><?= number_format($belumDiambil, 0, ',', '.') ?></strong></div></article>
    <article class="stat"><span class="stat-icon green">Rp</span><div><p>Total pendapatan</p><strong>Rp <?= number_format($totalOmzet, 0, ',', '.') ?></strong></div></article>
  </section>
  <section class="panel">
    <div class="panel-heading"><div><h2>Daftar transaksi</h2><p class="muted">Catatan pesanan yang masuk ke laundry.</p></div></div>
    <form class="filters" method="get"><label class="search">⌕ <input name="q" value="<?= e($search) ?>" placeholder="Cari nama atau kategori..."></label><select name="status" aria-label="Filter status"><option value="">Semua status</option><option <?= $status === 'Belum Diambil' ? 'selected' : '' ?>>Belum Diambil</option><option <?= $status === 'Sudah Diambil' ? 'selected' : '' ?>>Sudah Diambil</option></select><button class="button button-secondary" type="submit">Filter</button><?php if ($search || $status): ?><a class="clear" href="index.php">Reset</a><?php endif; ?></form>
    <div class="table-wrap"><table><thead><tr><th>Pelanggan</th><th>Tanggal masuk</th><th>Estimasi selesai</th><th>Kategori</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
      <?php if (!$transaksi): ?><tr><td colspan="8" class="empty">Belum ada transaksi yang cocok.</td></tr><?php endif; ?>
      <?php foreach ($transaksi as $item): ?><tr><td class="customer"><?= e($item['nama_konsumen']) ?></td><td><?= e($item['masuk']) ?></td><td><?= e($item['keluar']) ?></td><td><?= e($item['kategori']) ?></td><td><?= number_format((int) $item['berat'], 0, ',', '.') ?> kg</td><td class="money">Rp <?= number_format((int) $item['harga_total'], 0, ',', '.') ?></td><td><span class="badge <?= $item['status'] === 'Sudah Diambil' ? 'badge-green' : 'badge-amber' ?>"><?= e($item['status'] ?: 'Belum Diambil') ?></span></td><td class="actions"><a href="form.php?id=<?= (int) $item['id'] ?>">Edit</a><form method="post" action="hapus.php" onsubmit="return confirm('Hapus transaksi ini?')"><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button class="delete" type="submit">Hapus</button></form></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <footer class="table-footer">Menampilkan <?= count($transaksi) ?> dari <?= $jumlah ?> transaksi</footer>
  </section>
  <footer class="page-footer">LaundryCrafty <span>•</span> Sistem pencatatan transaksi</footer>
</main>
</body></html>
