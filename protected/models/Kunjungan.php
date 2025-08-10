<?php

class Kunjungan extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'kunjungan';
    }

    public function rules()
    {
        return [
            ['jenis_kunjungan', 'required'],
            ['keterangan', 'safe'],
            ['created_at', 'safe'],
        ];
    }
}
