<?php

namespace app\models;

use yii\db\ActiveRecord;

class Pengguna extends ActiveRecord
{
    public static function tableName()
    {
        return 'pengguna'; // nama tabel di database
    }

    public function rules(){
        return [
            [['id_pengguna', 'nama_pengguna', 'Kelas', 'Alamat_pengguna', 'No_telp'], 'required'],
        ];
    }
}
