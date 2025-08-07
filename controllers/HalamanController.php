<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\Pengguna;

Class HalamanController extends Controller{
    public $layout= 'blank';
    public function actionIndex(){
        return $this->render("index");
    }

    public function actionTentang(){
        return $this->render('tentang');
    }

    public function actionAnggota(){
        $anggota = Pengguna::find()->all();
        
    return $this->render('anggota', ['anggota' => $anggota]);

    }

    public function actionUpdate($id){
        $anggotas = $this->findModel($id);
        if($anggotas->load(Yii::$app->request->post()) && $anggotas->save()){
            return $this->redirect(['anggota']);
        }
        return $this->render('update',[
            'anggotas' => $anggotas,
        ]);

     
        
    }

     public function actionDelete($id){
        $this->findmodel($id)->delete();
        return $this->redirect(['anggota']);
    }
    
    protected function findmodel($id){
        if(($model = Pengguna::findone($id))!==null){
            return $model;
        }
        throw new NotFoundHttpException("Data tidak ditemukan");

   

        }
}