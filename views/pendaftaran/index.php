<?php

 use yii\helpers\Html;
 use yii\widgets\ActiveForm;

 /** @var app\models\PendaftaranForm $pendaftaran */
 /** @var yii\web\View $this */

$this->title = 'Pendaftaran';
 ?>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran</title>
    <link rel="stylesheet" href="<?= Yii::getAlias('@web/css/Pendaftarananggota.css')?>">
</head>
<body>
<header>
        <div class="header-content">
            <img src="<?= Yii::getAlias('@web/img/df0b8712-5c80-48ec-b956-2e6cb8903978-removebg-preview.png') ?>" alt="Logo" class="logo">
            <h1>PERISAI DIRI SMKN 1 KATAPANG</h1>
            <nav>
            <?= Html::a('Halaman', ['halaman/index'])?>
            <?= Html::a('Tentang', ['halaman/tentang'])?>
            <?= Html::a('Pendaftaran',  ['pendaftaran/index'])?>
            <?= Html::a('Login', ['pendaftaran/admin'])?>
            </nav>
        </div>
    </header>

    <div class="content">
        <h2>Pendaftaran</h2>
        <?php    $form = ActiveForm::begin();?>
        <table>
        <tr>
            <td>
                <h3>NIS</h3>
                 <?= $form->field($pendaftaran, 'id_pengguna')->textInput(['placeholder' => 'NIS'])->label(false) ?>
            </td>
        </tr>

        <tr>
            <td>
                <h3>Nama</h3>
                <?= $form->field($pendaftaran, 'nama_pengguna')->textInput(['placeholder' => 'Nama'])->label(false) ?>
            </td>
        </tr>

        <tr>
            <td>
                <h3>Kelas</h3>
                 <?= $form->field($pendaftaran, 'Kelas')->textInput(['placeholder' => 'Kelas'])->label(false) ?>
            </td>
            </td>
        </tr>

        <tr>
            <td>
                <h3>Alamat</h3>
                <?= $form->field($pendaftaran, 'Alamat_pengguna')->textInput(['placeholder' => 'Alamat'])->label(false) ?>
            </td>
        </tr>

        <tr>
            <td>
                <h3>No Telp</h3>
                 <?= $form->field($pendaftaran, 'No_telp')->textInput(['placeholder' => 'No Telepon'])->label(false) ?>
            </td>
        </tr>

        <tr>
            <td>
                 <?= Html::submitButton('Daftar', ['class' => 'btn-submit']) ?>
            </td>
        </tr>
    </table>

     <?php ActiveForm::end(); ?>
    </div>
    
</body>
</html>

