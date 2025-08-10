<?php

class Pegawai extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pegawai';
    }

    public function rules()
    {
        return [
            ['nama, jabatan, alamat, phone, email', 'required'],
            ['email', 'email'],
            ['phone', 'length', 'max' => 20],
            ['created_at', 'safe'],
        ];
    }
}
