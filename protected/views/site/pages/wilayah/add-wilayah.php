<?php
$this->pageTitle = "Tambah Wilayah - " . Yii::app()->name;
?>

<h2>Tambah Wilayah</h2>

<?php if($model->hasErrors()): ?>
    <div class="error-message" style="color:red;margin-bottom:15px;">
        <?php echo CHtml::errorSummary($model); ?>
    </div>
<?php endif; ?>

<?php echo CHtml::beginForm(); ?>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'provinsi'); ?>
    <?php echo CHtml::activeTextField($model, 'provinsi', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'kabupaten'); ?>
    <?php echo CHtml::activeTextField($model, 'kabupaten', ['required' => true]); ?>
</div>

<div class="form-group">
    <?php echo CHtml::activeLabel($model, 'kecamatan'); ?>
    <?php echo CHtml::activeTextField($model, 'kecamatan', ['required' => true]); ?>
</div>

<a href="<?php echo Yii::app()->createUrl('site/listWilayah'); ?>" class="cancel-btn">Cancel</a>
<button type="submit" class="save-btn">Simpan</button>

<?php echo CHtml::endForm(); ?>
