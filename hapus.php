<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan.'); }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }
$statement = $pdo->prepare('DELETE FROM transaksi WHERE id = ?');
$statement->execute([$id]);
header('Location: index.php?pesan=' . rawurlencode('Transaksi berhasil dihapus.'));
