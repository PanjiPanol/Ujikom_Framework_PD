<?php

use yii\helpers\Html;
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Perisai Diri</title>
  <link rel="stylesheet" href="<?=Yii::getAlias('@web/css/TentangPD.css')?>">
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
        <?= Html::a('Pendaftaran', ['pendaftaran/index'])?>
         <?= Html::a('Login', ['pendaftaran/admin'])?>
    </nav>
</header>

      <div class="content">
        <h2>Lambang Perisai Diri</h2>

        <section>
        <h4>Deskripsi lambang</h4>
        <ol type="1" style="font-size: large;">
        <li>Arti Lambang</li>
        <ul style="list-style: square;">
            <li>Manusia Duduk Bersikap Bunga Sepasang</li>
            <p>
              Arti dari elemen dari logo Perisai Diri yang paling mencolok ini adalah bahwa Perisai Diri memiliki makna bahwa Kelatnas Indonesia Perisai Diri bertaqwa kepada Tuhan yang Maha Esa dan penuh dengan rasa tanggung jawab menjalankan asas dan tujuan Kelatnas Indonesia Perisai Diri. Gambar manusia tersebut berwarna putih karena memiliki arti bahwa saat sujud harus dalam keadaan bersih alias memiliki satu tujuan.
            </p>
            <li>Teratai Kuning Berdaun Lima</li>
            <p>
              Bunga teratai kuning yang terdapat dibawah mengartikan bahwa menjalankan tujuan Kelatnas Indonesia Perisai Diri berazaskan Pancasila. Bunga teratai tersebut juga melambangkan sikap kesetiaan.
            </p>
            <li>Bendera Putih Bertulis "PERISAI DIRI"</li>
            <p>
              Bendera putih yang bertulis “PERISAI DIRI” yang berada di bawah teratai memiliki arti bahwa Kelatnas Indonesia Perisai Diri mempunyai sikap hidup yang dinamis, memiliki tekad yang kuat untuk mengembangkan bela diri Indonesia umumnya.
            </p>
            <li>Bendera Merah Bertepi Kuning</li>
            <p>
              Bendera dibelakang yang berupa segitiga memiliki 3 makna, yakni Tujuan Luhur, Hidup, dan kekuatan.
            </p>
            <li>Warna Merah dan Putih</li>
            <p>
              Warna yang digunakan dalam logo IPSI Perisai Diri memiliki maknanya tersendiri. Warna-warna ini memiliki arti asal dan perantaraan ayah dan ibu.
            </p>
        </ul>
         
          <h4>Janji Perisai Diri</h4>
            <li>Kami Keluarga Silat Nasional Perisai Diri Berjanji :</li>
            <ol type="a">
                <li>Bertaqwa Kepada Tuhan Yang Maha Esa.</li>
                <li>Setia dan taat kepada Negara Kesatuan Republik Indonesia</li>
                <li>Mendahulukan kepentingan negara diatas kepentingan pribadi dan golongan</li>
                <li>Patuh kepada perguruan dan melaksanakan dengan penuh rasa tanggungjawab asas dan tujuannya</li>
                <li>Memupuk rasa kasih sayang dan kekeluargaan diantara sesama anggota.</li>
            </ol>
      </section>
            <a href="Halaman.html" class="button-back">Kembali</a>
  
</body>
</html>