<?php
$this->pageTitle = "Tambah Pegawai - " . Yii::app()->name;
?>

<h2>Tambah Pegawai</h2>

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
    <?php echo CHtml::activeLabel($model, 'jabatan'); ?>
    <?php echo CHtml::activeTextField($model, 'jabatan', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'alamat'); ?>
    <?php echo CHtml::activeTextArea($model, 'alamat', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'phone'); ?>
    <?php echo CHtml::activeTextField($model, 'phone', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'email'); ?>
    <?php echo CHtml::activeTextField($model, 'email', ['required' => true]); ?>
</div>

<a href="<?php echo Yii::app()->createUrl('site/listPegawai'); ?>" class="cancel-btn">Cancel</a>
<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>
