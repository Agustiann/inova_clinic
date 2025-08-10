<?php
$this->pageTitle = "Edit Pengguna - " . Yii::app()->name;
?>

<h2>Edit Pengguna</h2>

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
    <small style="color:gray;">Kosongkan jika tidak ingin mengganti password</small><br>
    <?php echo CHtml::activePasswordField($model, 'password'); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'password_repeat'); ?>
    <?php echo CHtml::activePasswordField($model, 'password_repeat'); ?>
</div>

<a href="<?php echo Yii::app()->createUrl('site/listPengguna'); ?>" class="cancel-btn">Cancel</a>
<button type="submit" class="save-btn">Update</button>

<?php echo CHtml::endForm(); ?>
