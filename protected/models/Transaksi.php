<?php

class Transaksi extends CActiveRecord
{
    public $obat_id = [];
    public $jumlah = [];

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'transaksi';
    }

    public function rules()
    {
        return [
            ['pasien_id, tindakan_id, user_id', 'required'],
            ['pasien_id, tindakan_id, user_id', 'numerical', 'integerOnly' => true],
            ['total_harga', 'numerical'],
            ['tanggal_kunjungan', 'safe'],
            ['obat_id, jumlah', 'safe'],
        ];
    }

    public function relations()
    {
        return [
            'pasien' => [self::BELONGS_TO, 'Pasien', 'pasien_id'],
            'tindakan' => [self::BELONGS_TO, 'Tindakan', 'tindakan_id'],
            'user' => [self::BELONGS_TO, 'Pengguna', 'user_id'],
            'transaksiObats' => [self::HAS_MANY, 'TransaksiObat', 'transaksi_id'],
        ];
    }
}

class TransaksiObat extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'transaksi_obat';
    }

    public function rules()
    {
        return [
            ['transaksi_id, obat_id, jumlah', 'required'],
            ['transaksi_id, obat_id, jumlah', 'numerical', 'integerOnly' => true],
            ['total_harga', 'numerical'],
        ];
    }

    public function relations()
    {
        return [
            'transaksi' => [self::BELONGS_TO, 'Transaksi', 'transaksi_id'],
            'obat' => [self::BELONGS_TO, 'Obat', 'obat_id'],
        ];
    }
}
