<?php

class Invoice extends CActiveRecord
{
    public $metode_bayar;
    public $total_bayar;
    public $status;
    public $file_invoice;

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'invoice';
    }

    public function rules()
    {
        return [
            ['transaksi_id, id_pengguna, metode_bayar, total_bayar', 'required'],
            ['transaksi_id, transaksi_obat_id, id_pengguna', 'numerical', 'integerOnly' => true],
            ['total_bayar', 'numerical'],
            ['metode_bayar', 'length', 'max' => 100],
            ['file_invoice', 'length', 'max' => 255],
            ['status', 'boolean'],
            ['created_at', 'safe'],
        ];
    }

    public function relations()
    {
        return [
            'transaksi' => [self::BELONGS_TO, 'Transaksi', 'transaksi_id'],
            'transaksiObat' => [self::BELONGS_TO, 'TransaksiObat', 'transaksi_obat_id'],
            'pengguna' => [self::BELONGS_TO, 'Pengguna', 'id_pengguna'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'transaksi_id' => 'Transaksi',
            'transaksi_obat_id' => 'Transaksi Obat',
            'id_pengguna' => 'Pengguna',
            'metode_bayar' => 'Metode Bayar',
            'total_bayar' => 'Total Bayar',
            'status' => 'Status',
            'created_at' => 'Tanggal Dibuat',
            'file_invoice' => 'File Invoice',
        ];
    }
}
