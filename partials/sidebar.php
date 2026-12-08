<?php
$kategoriAktif = $kategoriTerpilih ?? 0;
$daftarKategori = $kategori ?? [];
?>
<aside class="sidebar">
    <h2>Cari buku</h2>
    <form action="index.php" method="get" class="form-cari">
        <label for="cari">Judul atau penulis</label>
        <input type="text" id="cari" name="cari"
               value="<?= htmlspecialchars($kunci ?? "") ?>">
        <button type="submit">Cari</button>
    </form>

    <h2>Kategori</h2>
    <ul class="daftar-kategori">
        <li>
            <a href="index.php" class="<?= $kategoriAktif === 0 ? "aktif" : "" ?>">
                Semua kategori
            </a>
        </li>
        <?php foreach ($daftarKategori as $id => $nama): ?>
            <li>
                <a href="index.php?kategori=<?= (int) $id ?>"
                   class="<?= $kategoriAktif === (int) $id ? "aktif" : "" ?>">
                    <?= htmlspecialchars($nama) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Ringkasan</h2>
    <ul class="ringkasan">
        <li><span>Judul terdaftar</span><strong><?= (int) ($ringkas["judul"] ?? 0) ?></strong></li>
        <li><span>Total stok</span><strong><?= (int) ($ringkas["stok"] ?? 0) ?></strong></li>
        <li><span>Kategori</span><strong><?= count($daftarKategori) ?></strong></li>
    </ul>
</aside>