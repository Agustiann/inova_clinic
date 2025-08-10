<?php

class Obat extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'obat';
    }

    public function rules()
    {
        return [
            ['nama_obat, harga, stok', 'required'],
            ['harga', 'numerical'],
            ['stok', 'numerical', 'integerOnly' => true],
            ['satuan', 'safe'],
        ];
    }
}
