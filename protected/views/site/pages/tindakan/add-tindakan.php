<?php
$this->pageTitle = "Tambah Tindakan - " . Yii::app()->name;
?>

<h2>Tambah Tindakan</h2>

<?php if($model->hasErrors()): ?>
    <div class="error-message" style="color:red;margin-bottom:15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(); ?>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'nama_tindakan'); ?>
    <?php echo CHtml::activeTextField($model, 'nama_tindakan', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'harga'); ?>
    <?php echo CHtml::activeNumberField($model, 'harga', ['required' => true]); ?>
</div>

<a href="<?php echo Yii::app()->createUrl('site/listTindakan'); ?>" class="cancel-btn">Cancel</a>
<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>
