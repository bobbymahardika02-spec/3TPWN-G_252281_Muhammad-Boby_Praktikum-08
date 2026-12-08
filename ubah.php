<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Ubah Buku";
$errors = [];
$kategori = ambilKategori($koneksi);

$ringkas = ["judul" => 0, "stok" => 0];
try {
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Ringkasan gagal dimuat: " . $e->getMessage());
}

$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$isian = [
    "judul"       => $buku["judul"],
    "penulis"     => $buku["penulis"],
    "kategori_id" => (int) $buku["kategori_id"],
    "tahun"       => (int) $buku["tahun"],
    "stok"        => (int) $buku["stok"],
];

if (isset($_POST["simpan"])) {
    if (!tokenSah()) {
        header("Location: index.php?status=token");
        exit;
    }

    $isian = [
        "judul"       => trim($_POST["judul"] ?? ""),
        "penulis"     => trim($_POST["penulis"] ?? ""),
        "kategori_id" => (int) ($_POST["kategori_id"] ?? 0),
        "tahun"       => (int) ($_POST["tahun"] ?? 0),
        "stok"        => (int) ($_POST["stok"] ?? 0),
    ];

    if ($isian["judul"] === "") {
        $errors[] = "Judul wajib diisi.";
    }
    if ($isian["penulis"] === "") {
        $errors[] = "Penulis wajib diisi.";
    }
    if (!isset($kategori[$isian["kategori_id"]])) {
        $errors[] = "Kategori belum dipilih dengan benar.";
    }
    if ($isian["tahun"] < 1900 || $isian["tahun"] > 2026) {
        $errors[] = "Tahun harus berada antara 1900 dan 2026.";
    }
    if ($isian["stok"] < 0) {
        $errors[] = "Stok tidak boleh bernilai negatif.";
    }

    if ($errors === []) {
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE buku
             SET judul = ?, penulis = ?, kategori_id = ?, tahun = ?, stok = ?
             WHERE id = ?"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "ssiiii",
            $isian["judul"],
            $isian["penulis"],
            $isian["kategori_id"],
            $isian["tahun"],
            $isian["stok"],
            $id
        );
        mysqli_stmt_execute($stmt);

        header("Location: index.php?status=ubah");
        exit;
    }
}

require __DIR__ . "/partials/header.php";
?>

<div class="halaman-utama">
    <main class="konten">
        <h1><?= htmlspecialchars($judulHalaman) ?></h1>
        <p class="ringkas">Ubah isian, lalu simpan. Nomor baris tidak dapat diubah.</p>

        <?php if ($errors !== []): ?>
            <ul class="pesan-error">
                <?php foreach ($errors as $g): ?>
                    <li><?= htmlspecialchars($g) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="ubah.php" method="post" class="form-vertikal">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars(tokenCsrf()) ?>">

            <p>
                <label for="judul">Judul</label>
                <input type="text" id="judul" name="judul"
                       value="<?= htmlspecialchars($isian["judul"]) ?>" required>
            </p>
            <p>
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis"
                       value="<?= htmlspecialchars($isian["penulis"]) ?>" required>
            </p>
            <p>
                <label for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" required>
                    <?php foreach ($kategori as $kategoriId => $nama): ?>
                        <option value="<?= (int) $kategoriId ?>"
                            <?= (int) $kategoriId === $isian["kategori_id"] ? "selected" : "" ?>>
                            <?= htmlspecialchars($nama) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="tahun">Tahun</label>
                <input type="number" id="tahun" name="tahun" min="1900" max="2026"
                       value="<?= (int) $isian["tahun"] ?>" required>
            </p>
            <p>
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" min="0"
                       value="<?= (int) $isian["stok"] ?>" required>
            </p>
            <button type="submit" name="simpan">Simpan perubahan</button>
        </form>
    </main>

    <?php require __DIR__ . "/partials/sidebar.php"; ?>
</div>

<?php require __DIR__ . "/partials/footer.php"; ?>