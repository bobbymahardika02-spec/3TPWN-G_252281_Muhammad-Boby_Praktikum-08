<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($judulHalaman) ? htmlspecialchars($judulHalaman) . " &middot; " : "" ?><?= defined("NAMA_APLIKASI") ? htmlspecialchars(NAMA_APLIKASI) : "Perpus Mini" ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="brand" href="index.php"><?= defined("NAMA_APLIKASI") ? htmlspecialchars(NAMA_APLIKASI) : "Perpus Mini" ?></a>
    <nav class="menu">
        <a href="index.php">Katalog</a>
        <a href="tambah.php">Tambah Buku</a>
        <span class="akun">
            <?= htmlspecialchars($_SESSION["nama"] ?? "") ?> &middot;
            <a href="logout.php">Keluar</a>
        </span>
    </nav>
</header>