<?php
$this->pageTitle = "Tambah Pengguna - " . Yii::app()->name;
?>

<h2>Tambah Pengguna</h2>

<?php if($model->hasErrors()): ?>
    <div class="error-message" style="color:red;margin-bottom:15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(); ?>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'role'); ?>
    <?php echo CHtml::activeDropDownList($model, 'role', [
        '' => 'Pilih Role',
        'Admin' => 'Admin',
        'Petugas_pendaftaran' => 'Petugas Pendaftaran',
        'Dokter' => 'Dokter',
        'Kasir' => 'Kasir',
    ], ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'nama_lengkap'); ?>
    <?php echo CHtml::activeTextField($model, 'nama_lengkap', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'username'); ?>
    <?php echo CHtml::activeTextField($model, 'username', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'password'); ?>
    <?php echo CHtml::activePasswordField($model, 'password', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'password_repeat'); ?>
    <?php echo CHtml::activePasswordField($model, 'password_repeat', ['required' => true]); ?>
</div>

<a href="<?php echo Yii::app()->createUrl('site/listPengguna'); ?>" class="cancel-btn">Cancel</a>
<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>
