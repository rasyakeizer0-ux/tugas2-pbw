<?php
/*
 * Tugas 2 Pemrograman Web - Program Penghitung Nilai Mahasiswa
 * Nama : M Rasya Keizer Fatari
 * NIM  : 2557071004
 * Nilai Akhir = (Tugas x 30%) + (UTS x 30%) + (UAS x 40%)
 *
 * Fitur wajib   : variabel, operator aritmatika, percabangan, 3 function utama
 * Fitur tambahan: validasi 0-100, function predikat, banyak mahasiswa sekaligus
 */

/* =========================================================
 * BAGIAN 1 - FUNCTION BUATAN SENDIRI
 * ========================================================= */

/**
 * Menghitung nilai akhir berdasarkan bobot:
 * tugas 30%, UTS 30%, UAS 40%.
 */
function hitungNilaiAkhir(float $tugas, float $uts, float $uas): float
{
    $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
    return round($nilaiAkhir, 2); // dibulatkan 2 desimal agar batas grade akurat
}

/**
 * Menentukan grade berdasarkan nilai akhir.
 * 85-100 = A | 75-84.99 = B | 65-74.99 = C | 50-64.99 = D | <50 = E
 */
function tentukanGrade(float $nilaiAkhir): string
{
    if ($nilaiAkhir >= 85) {
        return 'A';
    } elseif ($nilaiAkhir >= 75) {
        return 'B';
    } elseif ($nilaiAkhir >= 65) {
        return 'C';
    } elseif ($nilaiAkhir >= 50) {
        return 'D';
    } else {
        return 'E';
    }
}

/**
 * Menentukan status kelulusan: lulus jika nilai akhir minimal 65.
 */
function tentukanStatus(float $nilaiAkhir): string
{
    return ($nilaiAkhir >= 65) ? 'Lulus' : 'Tidak Lulus';
}

/**
 * [Tantangan] Memberikan predikat berdasarkan nilai akhir.
 */
function tentukanPredikat(float $nilaiAkhir): string
{
    if ($nilaiAkhir >= 85) {
        return 'Sangat Baik';
    } elseif ($nilaiAkhir >= 75) {
        return 'Baik';
    } elseif ($nilaiAkhir >= 65) {
        return 'Cukup';
    } elseif ($nilaiAkhir >= 50) {
        return 'Kurang';
    } else {
        return 'Sangat Kurang';
    }
}

/**
 * [Tantangan] Validasi: nilai harus berupa angka dalam rentang 0 sampai 100.
 */
function validasiNilai(string $nilai): bool
{
    if ($nilai === '' || !is_numeric($nilai)) {
        return false;
    }
    return ((float) $nilai >= 0 && (float) $nilai <= 100);
}

/** Merapikan input nilai (koma desimal "82,5" diubah menjadi "82.5"). */
function bersihkanNilai(string $nilai): string
{
    return str_replace(',', '.', trim($nilai));
}

/** Format angka gaya Indonesia: 82.5 -> "82,5" (tanpa nol di belakang koma). */
function formatAngka(float $angka): string
{
    $teks = number_format($angka, 2, ',', '.');
    return rtrim(rtrim($teks, '0'), ',');
}

/** Singkatan htmlspecialchars agar output aman dari XSS. */
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

/** Membuat satu baris input mahasiswa pada form. */
function tampilBarisInput(array $row): string
{
    return '
    <div class="baris">
        <input type="text"   name="nama[]"  placeholder="Nama"  value="' . e($row['nama']) . '">
        <input type="text"   name="nim[]"   placeholder="NIM"   value="' . e($row['nim']) . '">
        <input type="text"   name="tugas[]" placeholder="Tugas" value="' . e($row['tugas']) . '" inputmode="decimal">
        <input type="text"   name="uts[]"   placeholder="UTS"   value="' . e($row['uts']) . '" inputmode="decimal">
        <input type="text"   name="uas[]"   placeholder="UAS"   value="' . e($row['uas']) . '" inputmode="decimal">
        <button type="button" class="hapus" title="Hapus baris">&times;</button>
    </div>';
}

/* =========================================================
 * BAGIAN 2 - PROGRAM UTAMA
 * ========================================================= */

$kosong = ['nama' => '', 'nim' => '', 'tugas' => '', 'uts' => '', 'uas' => ''];
$dataInput = [];   // data mentah dari form
$errors    = [];   // pesan kesalahan validasi
$hasil     = [];   // hasil perhitungan

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kolom = ['nama', 'nim', 'tugas', 'uts', 'uas'];
    $jumlah = (isset($_POST['nama']) && is_array($_POST['nama'])) ? count($_POST['nama']) : 0;

    // 1) Ambil data tiap baris
    for ($i = 0; $i < $jumlah; $i++) {
        $row = [];
        foreach ($kolom as $k) {
            $nilai = (isset($_POST[$k]) && is_array($_POST[$k])) ? (string) ($_POST[$k][$i] ?? '') : '';
            $row[$k] = in_array($k, ['tugas', 'uts', 'uas'], true) ? bersihkanNilai($nilai) : trim($nilai);
        }
        $dataInput[] = $row;
    }

    // 2) Validasi
    foreach ($dataInput as $i => $row) {
        $no = $i + 1;
        if ($row['nama'] === '') {
            $errors[] = "Mahasiswa ke-$no: nama tidak boleh kosong.";
        }
        if ($row['nim'] === '' || !ctype_digit($row['nim'])) {
            $errors[] = "Mahasiswa ke-$no: NIM harus diisi dan hanya berisi angka.";
        }
        foreach (['tugas' => 'Tugas', 'uts' => 'UTS', 'uas' => 'UAS'] as $k => $label) {
            if (!validasiNilai($row[$k])) {
                $errors[] = "Mahasiswa ke-$no: nilai $label harus berupa angka antara 0 sampai 100.";
            }
        }
    }
    if (empty($dataInput)) {
        $errors[] = 'Belum ada data mahasiswa yang diisi.';
    }

    // 3) Hitung (hanya jika semua data valid)
    if (empty($errors)) {
        foreach ($dataInput as $row) {
            $nama       = $row['nama'];
            $nim        = $row['nim'];
            $nilaiTugas = (float) $row['tugas'];
            $nilaiUTS   = (float) $row['uts'];
            $nilaiUAS   = (float) $row['uas'];

            // memanggil ketiga function utama + function tambahan
            $nilaiAkhir = hitungNilaiAkhir($nilaiTugas, $nilaiUTS, $nilaiUAS);
            $grade      = tentukanGrade($nilaiAkhir);
            $status     = tentukanStatus($nilaiAkhir);
            $predikat   = tentukanPredikat($nilaiAkhir);

            $hasil[] = compact('nama', 'nim', 'nilaiTugas', 'nilaiUTS', 'nilaiUAS',
                               'nilaiAkhir', 'grade', 'status', 'predikat');
        }
    }
} else {
    // Tampilan awal: data mahasiswa (nilai contoh dari soal)
    $dataInput[] = ['nama' => 'M Rasya Keizer Fatari', 'nim' => '2557071004', 'tugas' => '80', 'uts' => '75', 'uas' => '90'];
}

if (empty($dataInput)) {
    $dataInput[] = $kosong;
}

// Ringkasan kelas
$jumlahLulus = 0;
$totalNilai  = 0.0;
foreach ($hasil as $h) {
    $totalNilai += $h['nilaiAkhir'];
    if ($h['status'] === 'Lulus') {
        $jumlahLulus++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penghitung Nilai Mahasiswa</title>
    <style>
        :root { --biru:#1d4ed8; --bg:#f3f6fb; --garis:#d6deeb; --hijau:#15803d; --merah:#b91c1c; }
        * { box-sizing: border-box; }
        body { margin:0; font-family:"Segoe UI",Arial,sans-serif; background:var(--bg); color:#1f2937; }
        .wrap { max-width:960px; margin:0 auto; padding:28px 16px 48px; }
        h1 { margin:0 0 4px; font-size:1.7rem; }
        .sub { margin:0 0 22px; color:#6b7280; }
        .card { background:#fff; border:1px solid var(--garis); border-radius:12px; padding:20px; margin-bottom:20px; }
        .card h2 { margin:0 0 12px; font-size:1.1rem; }
        .rumus { background:#eff6ff; border-left:4px solid var(--biru); padding:10px 14px; border-radius:6px; font-size:.92rem; }
        .head, .baris { display:grid; grid-template-columns:1.6fr 1.3fr .8fr .8fr .8fr 40px; gap:8px; align-items:center; }
        .head { font-size:.8rem; font-weight:600; color:#6b7280; margin:14px 0 6px; }
        .baris { margin-bottom:8px; }
        input { width:100%; padding:9px 10px; border:1px solid var(--garis); border-radius:8px; font-size:.95rem; }
        input:focus { outline:2px solid #93c5fd; border-color:var(--biru); }
        button { cursor:pointer; font-size:.95rem; border:0; border-radius:8px; padding:10px 16px; }
        .hapus { background:#fee2e2; color:var(--merah); font-size:1.2rem; padding:6px 0; }
        .tambah { background:#e5e7eb; }
        .hitung { background:var(--biru); color:#fff; font-weight:600; }
        .aksi { display:flex; gap:10px; margin-top:14px; flex-wrap:wrap; }
        .error { background:#fef2f2; border:1px solid #fecaca; color:var(--merah); border-radius:10px; padding:12px 16px; margin-bottom:20px; }
        .error ul { margin:6px 0 0 18px; padding:0; }
        .tabel-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:.92rem; }
        th, td { padding:9px 10px; border-bottom:1px solid var(--garis); text-align:center; white-space:nowrap; }
        th { background:#f1f5f9; }
        td.kiri, th.kiri { text-align:left; }
        .lulus { color:var(--hijau); font-weight:700; }
        .gagal { color:var(--merah); font-weight:700; }
        .ringkas { display:flex; gap:12px; flex-wrap:wrap; margin-top:14px; }
        .ringkas div { flex:1; min-width:150px; background:#f8fafc; border:1px solid var(--garis); border-radius:10px; padding:10px 14px; }
        .ringkas b { display:block; font-size:1.2rem; }
        @media (max-width:640px) {
            .head { display:none; }
            .baris { grid-template-columns:1fr 1fr; }
            .hapus { grid-column:span 2; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Penghitung Nilai Mahasiswa</h1>
    <p class="sub">Tugas 2 Pemrograman Web &middot; D3 Manajemen Informatika<br>M Rasya Keizer Fatari &middot; 2557071004</p>

    <div class="card">
        <h2>Input Data Mahasiswa</h2>
        <div class="rumus">
            <b>Nilai Akhir</b> = (Tugas &times; 30%) + (UTS &times; 30%) + (UAS &times; 40%) &nbsp;|&nbsp;
            Lulus jika nilai akhir &ge; 65
        </div>

        <form method="post" action="" novalidate>
            <div class="head"><span>Nama</span><span>NIM</span><span>Tugas</span><span>UTS</span><span>UAS</span><span></span></div>
            <div id="daftar">
                <?php foreach ($dataInput as $row) { echo tampilBarisInput($row); } ?>
            </div>
            <div class="aksi">
                <button type="button" class="tambah" id="btnTambah">+ Tambah Mahasiswa</button>
                <button type="submit" class="hitung">Hitung Nilai</button>
            </div>
        </form>
    </div>

    <?php if (!empty($errors)) : ?>
        <div class="error">
            <b>Data belum valid:</b>
            <ul><?php foreach ($errors as $pesan) { echo '<li>' . e($pesan) . '</li>'; } ?></ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($hasil)) : ?>
        <div class="card">
            <h2>Hasil Perhitungan</h2>
            <div class="tabel-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th><th class="kiri">Nama</th><th>NIM</th>
                            <th>Tugas</th><th>UTS</th><th>UAS</th>
                            <th>Nilai Akhir</th><th>Grade</th><th>Predikat</th><th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($hasil as $i => $h) : ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td class="kiri"><?= e($h['nama']) ?></td>
                            <td><?= e($h['nim']) ?></td>
                            <td><?= formatAngka($h['nilaiTugas']) ?></td>
                            <td><?= formatAngka($h['nilaiUTS']) ?></td>
                            <td><?= formatAngka($h['nilaiUAS']) ?></td>
                            <td><b><?= formatAngka($h['nilaiAkhir']) ?></b></td>
                            <td><b><?= $h['grade'] ?></b></td>
                            <td><?= $h['predikat'] ?></td>
                            <td class="<?= $h['status'] === 'Lulus' ? 'lulus' : 'gagal' ?>"><?= $h['status'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (count($hasil) === 1) : $h = $hasil[0]; ?>
                <p style="margin:14px 0 0;font-size:.92rem;color:#4b5563;">
                    Perhitungan: (<?= formatAngka($h['nilaiTugas']) ?> &times; 0,3) +
                    (<?= formatAngka($h['nilaiUTS']) ?> &times; 0,3) +
                    (<?= formatAngka($h['nilaiUAS']) ?> &times; 0,4) = <b><?= formatAngka($h['nilaiAkhir']) ?></b>
                </p>
            <?php endif; ?>

            <div class="ringkas">
                <div>Jumlah mahasiswa<b><?= count($hasil) ?></b></div>
                <div>Lulus<b><?= $jumlahLulus ?></b></div>
                <div>Tidak lulus<b><?= count($hasil) - $jumlahLulus ?></b></div>
                <div>Rata-rata nilai akhir<b><?= formatAngka($totalNilai / count($hasil)) ?></b></div>
            </div>
        </div>
    <?php endif; ?>
</div>

<template id="tplBaris"><?= tampilBarisInput($kosong) ?></template>

<script>
    const daftar = document.getElementById('daftar');
    const tpl = document.getElementById('tplBaris');

    document.getElementById('btnTambah').addEventListener('click', () => {
        daftar.appendChild(tpl.content.cloneNode(true));
    });

    daftar.addEventListener('click', (ev) => {
        if (ev.target.classList.contains('hapus')) {
            if (daftar.children.length > 1) {
                ev.target.closest('.baris').remove();
            }
        }
    });
</script>
</body>
</html>
