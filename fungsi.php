<?php

function ambilKategori(mysqli $koneksi): array
{
    $kategori = [];
    $sql = "SELECT id, nama FROM kategori ORDER BY nama ASC";
    $hasil = mysqli_query($koneksi, $sql);

    if ($hasil) {
        while ($row = mysqli_fetch_assoc($hasil)) {
            $kategori[(int) $row["id"]] = $row["nama"];
        }
        mysqli_free_result($hasil);
    }

    return $kategori;
}

function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $cari = ""): array
{
    $sql = "SELECT b.id, b.judul, b.penulis, b.kategori_id, k.nama AS kategori, b.tahun, b.stok
            FROM buku b
            JOIN kategori k ON b.kategori_id = k.id
            WHERE 1=1";
    $types = "";
    $params = [];

    if ($kategoriId > 0) {
        $sql .= " AND b.kategori_id = ?";
        $types .= "i";
        $params[] = $kategoriId;
    }

    if ($cari !== "") {
        $sql .= " AND (b.judul LIKE ? OR b.penulis LIKE ?)";
        $types .= "ss";
        $like = "%" . $cari . "%";
        $params[] = $like;
        $params[] = $like;
    }

    $sql .= " ORDER BY b.judul ASC";

    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt === false) {
        throw new mysqli_sql_exception(mysqli_error($koneksi));
    }

    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $data = [];

    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $data[] = $row;
        }
        mysqli_free_result($res);
    }

    mysqli_stmt_close($stmt);
    return $data;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $ringkas = [
        "judul"    => 0,
        "stok"     => 0,
        "kategori" => 0,
    ];

    $resBuku = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_judul, COALESCE(SUM(stok), 0) AS total_stok FROM buku");
    if ($resBuku) {
        $row = mysqli_fetch_assoc($resBuku);
        $ringkas["judul"] = (int) ($row["jml_judul"] ?? 0);
        $ringkas["stok"]  = (int) ($row["total_stok"] ?? 0);
        mysqli_free_result($resBuku);
    }

    $resKat = mysqli_query($koneksi, "SELECT COUNT(*) AS jml_kat FROM kategori");
    if ($resKat) {
        $rowKat = mysqli_fetch_assoc($resKat);
        $ringkas["kategori"] = (int) ($rowKat["jml_kat"] ?? 0);
        mysqli_free_result($resKat);
    }

    return $ringkas;
}

function labelStok(int $stok): string
{
    if ($stok <= 0) {
        return "Habis";
    }
    if ($stok <= 2) {
        return "Menipis";
    }
    return "Tersedia";
}

function tokenCsrf(): string
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token"];
}

function tokenSah(): bool
{
    $kirim = $_POST["token"] ?? "";

    if (!isset($_SESSION["token"]) || $kirim === "") {
        return false;
    }

    return hash_equals($_SESSION["token"], $kirim);
}

function ambilBukuSatu(mysqli $koneksi, int $id): array|false
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id, judul, penulis, kategori_id, tahun, stok
         FROM buku WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}