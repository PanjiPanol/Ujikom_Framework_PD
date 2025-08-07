<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\PendaftaranForm;
use app\models\LoginFormAdmin;

class PendaftaranController extends Controller
{

    public $layout = 'blank';

    public function actionIndex()
    {
        $pendaftaran = new PendaftaranForm();

        if ($pendaftaran->load(Yii::$app->request->post())) {
            if ($pendaftaran->save()) {
                Yii::$app->getSession()->setFlash('success', 'Pendaftaran Berhasil');
                return $this->redirect(['halaman/index']);
            } else {
                // return false;
                Yii::$app->getSession()->setFlash('error', 'Pendaftaran gagal, mungkin nis sudah dipakai');
            }
        }

        return $this->render('index', [
            'pendaftaran' => $pendaftaran,
        ]);
    }

    public function actionAdmin()
    {
        $login = new LoginFormAdmin();

        if ($login->load(Yii::$app->request->post()) && $login->login()) {
            return $this->redirect(['halaman/anggota']);
        }

        return $this->render('admin', [
            'login' => $login,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->admin->logout();
        return $this->redirect(['halaman/index']);
    }

}