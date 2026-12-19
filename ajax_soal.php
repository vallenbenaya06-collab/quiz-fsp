<?php
session_start();

require_once("soal.php");
require_once("jawaban.php");

$soalObj = new soal();
$jawabanObj = new jawaban();

$daftar_halaman = $soalObj->getAllPages();
$total_halaman = count($daftar_halaman);

if (isset($_POST['halaman_saat_ini']) && is_numeric($_POST['halaman_saat_ini'])) {
    $halaman_saat_ini = (int)$_POST['halaman_saat_ini'];
} elseif (isset($daftar_halaman[0])) {
    $halaman_saat_ini = $daftar_halaman[0];
} else {
    $halaman_saat_ini = 1;
}

if (isset($_POST['tombol'])) {
    $tombol = $_POST['tombol'];
} else {
    $tombol = 'Next';
}

// Simpan jawaban ke session
if (isset($_POST['jawaban']) && is_array($_POST['jawaban'])) {
    foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
        $idsoal = (int)$idsoal;
        $idjawaban = (int)$idjawaban;
        $is_benar = $jawabanObj->checkJawaban($idjawaban) ? 1 : 0;

        $_SESSION['jawaban_user'][$idsoal] = $idjawaban;
        $_SESSION['apakah_benar'][$idsoal] = $is_benar;
    }
}

$posisi = array_search($halaman_saat_ini, $daftar_halaman);
if ($posisi === false) {
    $posisi = 0;
}

$pesan_error = "";
$page_tujuan = $halaman_saat_ini;

if ($tombol == 'Next') {
    $soal_halaman_ini = $soalObj->getSoalByHalaman($halaman_saat_ini);
    $lengkap = true;
    foreach ($soal_halaman_ini as $s) {
        if (!isset($_SESSION['jawaban_user'][$s['idsoal']])) {
            $lengkap = false;
            break;
        }
    }

    if (!$lengkap) {
        $pesan_error = "Harap jawab semua soal pada halaman ini sebelum lanjut!";
        $page_tujuan = $halaman_saat_ini;
    } else {
        if ($posisi < $total_halaman - 1) {
            $page_tujuan = $daftar_halaman[$posisi + 1];
        } else {
            $page_tujuan = $daftar_halaman[$total_halaman - 1];
        }
    }
} elseif ($tombol == 'Previous') {
    if ($posisi > 0) {
        $page_tujuan = $daftar_halaman[$posisi - 1];
    } else {
        $page_tujuan = $daftar_halaman[0];
    }
}

$posisi_tujuan = array_search($page_tujuan, $daftar_halaman);
if ($posisi_tujuan === false) {
    $posisi_tujuan = 0;
}

$is_first_page = ($posisi_tujuan == 0);
$is_last_page = ($posisi_tujuan == $total_halaman - 1);

$list_soal = $soalObj->getSoalByHalaman($page_tujuan);
?>

<?php if (!empty($pesan_error)): ?>
    <div class="pesan-error">
        <?php echo htmlentities($pesan_error); ?>
    </div>
<?php endif; ?>

<div class="info-halaman">
    Halaman <?php echo ($posisi_tujuan + 1); ?> dari <?php echo $total_halaman; ?>
</div>

<input type="hidden" id="halaman_saat_ini" name="halaman_saat_ini" value="<?php echo $page_tujuan; ?>">

<div class="soal-grid">
    <?php foreach ($list_soal as $s): ?>
        <article class="soal-card">
            <div class="soal-judul">
                <?php echo $s['nomor'] . ". " . htmlentities($s['pertanyaan']); ?>
            </div>

            <?php $list_jawaban = $jawabanObj->getJawabanBySoal($s['idsoal']); ?>
            <ul class="opsi-list">
                <?php foreach ($list_jawaban as $j): ?>
                    <?php
                    $checked = "";
                    if (isset($_SESSION['jawaban_user'][$s['idsoal']]) && $_SESSION['jawaban_user'][$s['idsoal']] == $j['idjawaban']) {
                        $checked = "checked";
                    }
                    ?>
                    <li class="opsi-item">
                        <label>
                            <input type="radio" name="jawaban[<?php echo $s['idsoal']; ?>]" data-idsoal="<?php echo $s['idsoal']; ?>" value="<?php echo $j['idjawaban']; ?>" <?php echo $checked; ?>>
                            <?php echo htmlentities($j['isi_jawaban']); ?>
                        </label>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>
    <?php endforeach; ?>
</div>

<div class="nav-buttons">
    <?php if (!$is_first_page): ?>
        <input type="button" id="btn-prev" name="tombol" value="Previous" class="btn">
    <?php endif; ?>

    <div class="nav-buttons-right">
        <?php if ($is_last_page): ?>
            <input type="submit" id="btn-next-akhir" name="tombol" value="Next" class="btn btn-primary">
        <?php else: ?>
            <input type="button" id="btn-next" name="tombol" value="Next" class="btn btn-primary">
        <?php endif; ?>
    </div>
</div>
