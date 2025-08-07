<?php

namespace app\models;

use yii\db\ActiveRecord;

class PendaftaranForm extends ActiveRecord {

    Public static function tableName() {
        return 'pengguna';
    }

    public function rules() {
        return [
            [['id_pengguna', 'nama_pengguna', 'Alamat_pengguna', 'Kelas', 'No_telp'], 'required'],
            ['id_pengguna', 'unique', 'message' => 'NIS sudah terdaftar.'],
        ];
    }

//      public function daftar()
//     {
//         if ($this->validate()) {
//             return $this->save(false);
//         }
//         return false;
// }
}