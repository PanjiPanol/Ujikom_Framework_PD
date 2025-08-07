<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\Admin;


class LoginFormAdmin extends Model {

    public $username;

    public $password;

    public function rules() {
        return [
            [['username', 'password'], 'required'],
        ];
    }

    public function login(){
        $user = Admin::findOne(['username' => $this->username]);

        if ($user && $this->password === $user->password){
            return Yii::$app->admin->login($user);
        }

        $this->addError('password', 'Username atau password salah.');
        return false;
    }

}