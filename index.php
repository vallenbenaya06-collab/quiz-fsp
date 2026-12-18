<?php
session_start();

require_once("soal.php");
require_once("jawaban.php");

if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    unset($_SESSION['jawaban_user']);
    unset($_SESSION['apakah_benar']);
    header("Location: index.php");
    exit();
}

$soalObj = new soal();
$jawabanObj = new jawaban();

$daftar_halaman = $soalObj->getAllPages();
$total_halaman = count($daftar_halaman);

$pesan_error = "";
$page = isset($daftar_halaman[0]) ? $daftar_halaman[0] : 1;

// Proses submit halaman terakhir
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $halaman_saat_ini = (isset($_POST['halaman_saat_ini']) && is_numeric($_POST['halaman_saat_ini'])) ? (int)$_POST['halaman_saat_ini'] : $page;

    if (isset($_POST['jawaban']) && is_array($_POST['jawaban'])) {
        foreach ($_POST['jawaban'] as $idsoal => $idjawaban) {
            $idsoal = (int)$idsoal;
            $idjawaban = (int)$idjawaban;
            $is_benar = $jawabanObj->checkJawaban($idjawaban) ? 1 : 0;

            $_SESSION['jawaban_user'][$idsoal] = $idjawaban;
            $_SESSION['apakah_benar'][$idsoal] = $is_benar;
        }
    }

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
        $page = $halaman_saat_ini;
    } else {
        header("Location: kesimpulan.php");
        exit();
    }
}

$posisi = array_search($page, $daftar_halaman);
if ($posisi === false) {
    $posisi = 0;
}

$is_first_page = ($posisi === 0);
$is_last_page = ($total_halaman > 0 && $posisi === $total_halaman - 1);

$list_soal = $soalObj->getSoalByHalaman($page);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Online - Full Stack Programming</title>
    <link rel="stylesheet" href="style.css">
    <script src="jquery-3.7.1.js"></script>
</head>
<body>
    <main class="container">
        <header>
            <h1>Kuis Online Trivia</h1>
        </header>

        <?php if (empty($daftar_halaman) || empty($list_soal)): ?>
            <div class="soal-card">
                <p>Data soal belum tersedia di database.</p>
            </div>
        <?php else: ?>
            <form id="form-soal" method="POST" action="index.php">
                <div id="area-soal">
                    <?php if (!empty($pesan_error)): ?>
                        <div class="pesan-error">
                            <?php echo htmlentities($pesan_error); ?>
                        </div>
                    <?php endif; ?>

                    <div class="info-halaman">
                        Halaman <?php echo ($posisi + 1); ?> dari <?php echo $total_halaman; ?>
                    </div>

                    <input type="hidden" id="halaman_saat_ini" name="halaman_saat_ini" value="<?php echo $page; ?>">

                    <div class="soal-grid">
                        <?php foreach ($list_soal as $s): ?>
                            <article class="soal-card">
                                <div class="soal-judul">
                                    <?php echo $s['nomor'] . ". " . htmlentities((string)$s['pertanyaan']); ?>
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
                                                <?php echo htmlentities((string)$j['isi_jawaban']); ?>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="nav-buttons">
                        <?php if (!$is_first_page): ?>
                            <input type="submit" id="btn-prev" name="tombol" value="Previous" class="btn">
                        <?php endif; ?>

                        <div class="nav-buttons-right">
                            <?php if ($is_last_page): ?>
                                <input type="submit" id="btn-next-akhir" name="tombol" value="Next" class="btn btn-primary">
                            <?php else: ?>
                                <input type="submit" id="btn-next" name="tombol" value="Next" class="btn btn-primary">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </main>

    <script>
        $(document).ready(function() {
            function kirimAjax(tombol) {
                var halaman = $("#halaman_saat_ini").val();
                var jawaban = {};

                $("input[type='radio']:checked").each(function() {
                    var idsoal = $(this).attr("data-idsoal");
                    jawaban[idsoal] = $(this).val();
                });

                $.post("ajax_soal.php", {
                    halaman_saat_ini: halaman,
                    tombol: tombol,
                    jawaban: jawaban
                }).done(function(data) {
                    $("#area-soal").html(data);
                });
            }

            $("body").on("click", "#btn-next", function(e) {
                e.preventDefault();
                kirimAjax("Next");
            });

            $("body").on("click", "#btn-prev", function(e) {
                e.preventDefault();
                kirimAjax("Previous");
            });
        });
    </script>
</body>
</html>
