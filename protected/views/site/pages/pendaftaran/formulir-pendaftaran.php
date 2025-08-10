<?php
$this->pageTitle = "Formulir Pendaftaran Pasien - " . Yii::app()->name;
?>

<h2>Informasi Pasien</h2>
<p>Masukkan data pasien dengan lengkap dan benar.</p>

<?php if($model->hasErrors()): ?>
    <div class="error-message" style="color:red;margin-bottom:15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(); ?>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'nama'); ?>
    <?php echo CHtml::activeTextField($model, 'nama', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'nik'); ?>
    <?php echo CHtml::activeTextField($model, 'nik', [
        'id' => 'nikField',
        'maxlength' => 16,
        'pattern' => '[0-9]*',
        'inputmode' => 'numeric',
        'required' => true
    ]); ?>
    <div id="nikError" class="error-message" style="display:none;">NIK harus 16 karakter angka</div>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'alamat'); ?>
    <?php echo CHtml::activeDropDownList($model, 'alamat',
        CHtml::listData(Wilayah::model()->findAll(), 'id', function($wilayah) {
            return $wilayah->provinsi . " - " . $wilayah->kabupaten . " - " . $wilayah->kecamatan;
        }),
        ['prompt' => ' Pilih Wilayah ', 'required' => true]
    ); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'tanggal_lahir'); ?>
    <?php echo CHtml::activeDateField($model, 'tanggal_lahir', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'jenis_kelamin'); ?>
    <?php echo CHtml::activeDropDownList($model, 'jenis_kelamin', [
        '' => ' Pilih Jenis Kelamin ',
        'L' => 'Laki-Laki',
        'P' => 'Perempuan',
    ], ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'kunjungan_id'); ?>
    <?php echo CHtml::activeDropDownList($model, 'kunjungan_id',
        CHtml::listData(Kunjungan::model()->findAll(), 'id', 'jenis_kunjungan'),
        ['prompt' => ' Pilih Jenis Kunjungan ', 'required' => true]
    ); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'keterangan_kunjungan'); ?>
    <?php echo CHtml::activeTextArea($model, 'keterangan_kunjungan', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'id_pengguna'); ?>
    <?php echo CHtml::activeDropDownList($model, 'id_pengguna',
        CHtml::listData(Pengguna::model()->findAll('role=:role', [':role' => 'Dokter']), 'id', 'nama_lengkap'),
        ['prompt' => ' Pilih Dokter ', 'required' => true]
    ); ?>
</div>

<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>
<script>
document.getElementById('nikField').addEventListener('input', function() {
    let nikInput = this.value.replace(/\D/g, '');
    this.value = nikInput;
    let errorMsg = document.getElementById('nikError');

    if (nikInput.length !== 16) {
        this.classList.add('error-border');
        errorMsg.style.display = 'block';
    } else {
        this.classList.remove('error-border');
        errorMsg.style.display = 'none';
    }
});
</script>