<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Pengguna $anggotas */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= Yii::getAlias('@web/css/datapengguna.css')?>">
</head>
<body>
    <h1>Data Anggota</h1>
    <table border="1">
        <tr>
            <th>NIS</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kelas</th>
            <th>No_telp</th>
            <th colspan="2">Aksi</th>
        </tr>

     <?php foreach ($anggota as $anggotas): ?>
        <tr style="text-align: center;">
            <td><?= Html::encode($anggotas->id_pengguna) ?></td>
            <td><?= Html::encode($anggotas->nama_pengguna) ?></td>
            <td><?= Html::encode($anggotas->Alamat_pengguna) ?></td>
            <td><?= Html::encode($anggotas->Kelas) ?></td>
            <td><?= Html::encode($anggotas->No_telp) ?></td>
            <td>
                <?= Html::a('UPDATE', ['halaman/update', 'id' => $anggotas->id_pengguna]) ?>
                <?= Html::a('HAPUS', ['delete', 'id' => $anggotas->id_pengguna], [
                ]) ?>
            </td>
            
        </tr>
    <?php endforeach; ?>
</table>
<div style="text-align:center; margin-top:20px;">
    <?= Html::a('Logout', ['pendaftaran/logout'], ['class' => 'btn btn-danger']) ?>
</div>