<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var app\models\LoginFormAdmin $login */
/** @var yii\web\View $this */

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= Yii::getAlias('@web/css/Login.css')?>">
</head>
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
<body>
<div class="new">
<h2>Login</h2>
    <?php $form = ActiveForm::begin();?>
    <table>
        <tr>
            <td>
                User Name
            </td>
            <td>
               <?= $form->field($login, 'username')->textInput(['placeholder' => 'Masukkan username']) ?>
            </td>
        </tr>
        <tr>
            <td>
                Password
            </td>
            <td>
               <?= $form->field($login, 'password')->passwordInput(['placeholder' => 'Masukkan password']) ?>
            </td>
        </tr>
        <tr>
            <td>
                <!-- <button type="submit">submit</button>  -->
                 <?= Html::submitButton('submit', ['class' => 'btn-submit']) ?>
            </td>
        </tr>
    </table>
    <?php ActiveForm::end(); ?>
</div>
</body>

</html>