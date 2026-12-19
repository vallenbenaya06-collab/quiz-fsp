<?php
session_start();

require_once("soal.php");
require_once("jawaban.php");

$soalObj = new soal();
$jawabanObj = new jawaban();

$semua_soal = $soalObj->getAllSoal();
$skor_akhir = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesimpulan Quiz - Full Stack Programming</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header>
            <h1>Halaman Kesimpulan</h1>
            <p>Berikut adalah hasil evaluasi dari pengerjaan kuis Anda:</p>
        </header>

        <?php if (empty($semua_soal)): ?>
            <p>Tidak ada data soal yang dapat ditampilkan.</p>
        <?php else: ?>
            <div class="kesimpulan-list">
                <?php foreach ($semua_soal as $s): ?>
                    <?php
                    $idsoal = (int)$s['idsoal'];
                    $jawaban_user_id = null;
                    if (isset($_SESSION['jawaban_user'][$idsoal])) {
                        $jawaban_user_id = (int)$_SESSION['jawaban_user'][$idsoal];
                    }

                    $isi_user = "Tidak dijawab";
                    $is_benar = false;

                    if ($jawaban_user_id != null) {
                        $data_user = $jawabanObj->getJawabanById($jawaban_user_id);
                        if ($data_user) {
                            $isi_user = $data_user['isi_jawaban'];
                            $is_benar = ($data_user['benarkah'] == 1);
                        }
                    }

                    if ($is_benar) {
                        $skor_akhir += 10;
                    } else {
                        $data_benar = $jawabanObj->getJawabanBenar($idsoal);
                        if ($data_benar) {
                            $isi_benar = $data_benar['isi_jawaban'];
                        } else {
                            $isi_benar = "-";
                        }
                    }
                    ?>

                    <div class="kesimpulan-item">
                        <div class="kesimpulan-pertanyaan">
                            <?php echo $s['nomor'] . ". " . htmlentities($s['pertanyaan']); ?>
                        </div>

                        <?php if ($is_benar): ?>
                            <div class="jawaban-user">
                                Jawaban user : <?php echo htmlentities($isi_user); ?> <span class="teks-benar">(benar)</span>
                            </div>
                        <?php else: ?>
                            <div class="jawaban-user">
                                Jawaban user : <?php echo htmlentities($isi_user); ?> <span class="teks-salah">(salah)</span>
                            </div>
                            <div class="jawaban-benar">
                                Jawaban benar : <?php echo htmlentities($isi_benar); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="skor-box">
                Skor Akhir : <?php echo $skor_akhir; ?>
            </div>

            <div class="aksi-ulang">
                <a href="index.php?action=reset" class="btn btn-primary">PLAY AGAIN</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
