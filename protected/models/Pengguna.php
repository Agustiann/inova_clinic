<?php

class Pengguna extends CActiveRecord
{
    public $password_repeat;

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pengguna';
    }

    public function rules()
    {
        return [
            ['username, role, nama_lengkap', 'required'],
            ['password', 'required', 'on' => 'insert'],
            ['password', 'length', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Password tidak sama'],
            ['username', 'unique'],
            ['created_at', 'safe'],
        ];
    }
}
