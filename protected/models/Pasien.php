<?php

class Pasien extends CActiveRecord
{
    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'pasien';
    }

    public function rules()
    {
        return [
            ['nama, nik, alamat, tanggal_lahir, jenis_kelamin, kunjungan_id, keterangan_kunjungan, id_pengguna', 'required'],
            ['kunjungan_id', 'exist', 'attributeName' => 'id', 'className' => 'Kunjungan', 'message' => 'Kunjungan tidak ditemukan.'],
            ['nik', 'length', 'max' => 20],
            ['keterangan_kunjungan', 'safe'],
        ];
    }

    public function relations()
    {
        return [
            'wilayah' => [self::BELONGS_TO, 'Wilayah', 'alamat'],
            'kunjungan' => [self::BELONGS_TO, 'Kunjungan', 'kunjungan_id'],
            'dokter' => [self::BELONGS_TO, 'Pengguna', 'id_pengguna'],
        ];
    }
}
