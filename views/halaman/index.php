<?php

    use yii\helpers\Html;
      
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perisai Diri Ceuri</title>
    <link rel="stylesheet" href="<?= Yii::getAlias('@web/css/index.css')?>">
</head>
<body>
    <header>
        <div class="header-content">
            <img src="<?= Yii::getAlias('@web/img/df0b8712-5c80-48ec-b956-2e6cb8903978-removebg-preview.png') ?>" alt="Logo" class="logo">
            <h1>PERISAI DIRI<br>SMKN 1 KATAPANG</h1>
        </div>
        <nav>
            <?= Html::a('Halaman', ['index'])?>
            <?= Html::a('Tentang', ['tentang'])?>
            <?= Html::a('Pendaftaran',  ['pendaftaran/index'])?>
            <?= Html::a('Login', ['pendaftaran/admin'])?>
        </nav>
    </header>
    
    <div class="content">
        <h1>WELCOME</h1>
        <h3>PERISAI DIRI SMKN 1 KATAPANG</h3>
        <section>
            <h4>1. Sejarah Singkat Perisai Diri</h4>
            <p>
                <!-- Isi teks panjang sesuai dengan gambar -->
                Perisai Diri merupakan salah satu organisasi olahraga beladiri yang menjadi anggota IPSI (Ikatan Pencak Silat Indonesia), induk organisasi resmi pencak silat di Indonesia di bawah KONI (Komite Olahraga Nasional Indonesia). Perisai Diri menjadi salah satu dari sepuluh perguruan silat yang mendapat predikat Perguruan Historis karena mempunyai peran besar dalam sejarah terbentuk dan berkembangnya IPSI.

Perisai Diri didirikan secara resmi pada tanggal 2 Juli 1955 di Surabaya, Jawa Timur. Pendirinya adalah almarhum RM Soebandiman Dirdjoatmodjo, putra bangsawan Keraton Paku Alam. Sebelum mendirikan Perisai Diri secara resmi, beliau melatih silat di lingkungan Perguruan Taman Siswa atas permintaan pamannya, Ki Hajar Dewantoro.

Teknik silat Perisai Diri mengandung unsur 156 aliran silat dari berbagai daerah di Indonesia ditambah dengan aliran Shaolin (Siauw Liem) dari negeri Tiongkok. Pesilat diajarkan teknik beladiri yang efektif dan efisien, baik tangan kosong maupun dengan senjata. Metode praktis dalam Perisai Diri adalah latihan Serang Hindar yang mana menghasilkan motto “Pandai Silat Tanpa Cedera”.
            </p>

            <h4>2. Pendiri Perisai Diri</h4>

            <img src="<?= Yii::getAlias('@web/img/Pendiri.jpg') ?>" alt="RM Soebandiman Dirdjoatmodjo" style="float:right; width:250px; margin: 0 0 15px 15px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
            <p>
               Berikut ringkasan dari biografi RM Soebandiman Dirdjoatmodjo (Pak Dirdjo):

---

    RM Soebandiman Dirdjoatmodjo, dikenal sebagai Pak Dirdjo, lahir di Yogyakarta, 8 Januari 1913, di lingkungan Keraton Paku Alam. Sejak kecil ia mempelajari pencak silat dan tari di keraton. Setelah lulus HIK, ia merantau untuk memperdalam ilmu silat, berguru ke berbagai pendekar di Jawa, Semarang, Cirebon, hingga mempelajari silat Minangkabau dan Aceh.

Di Parakan, Banyumas, beliau mendirikan perguruan silat Eko Kalbu. Ia kemudian belajar ilmu bela diri Siauw Liem Sie (Shaolin) dari pendekar Tionghoa Yap Kie San selama 14 tahun. Dengan pengalaman luas dan penguasaan berbagai aliran silat, beliau meramu teknik beladiri yang alami dan ilmiah.

Setelah kembali ke Yogyakarta, beliau diminta oleh Ki Hajar Dewantara untuk mengajar silat di Taman Siswa. Pada 1947, ia menjadi PNS di Departemen Pendidikan dan Kebudayaan, lalu bertugas menyebarluaskan silat ke masyarakat dan kampus-kampus, termasuk UGM.

Tanggal 2 Juli 1955, di Surabaya, beliau mendirikan perguruan silat Perisai Diri bersama Imam Romelan. Perguruan ini menggabungkan silat tradisional dan teknik Shaolin, dengan motto: "Pandai Silat Tanpa Cedera". Tahun 1970, nama lengkap organisasi disepakati menjadi Kelatnas Indonesia Perisai Diri.
Pak Dirdjo wafat pada 9 Mei 1983. Pada 1986, pemerintah RI menganugerahkan gelar Pendekar Purna Utama atas jasanya mengembangkan budaya silat Indonesia.

            </p>
        </section>
    </div>
</body>
</html>
