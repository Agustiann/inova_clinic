<?php
$this->pageTitle = Yii::app()->name;
?>

<div class="form-image">
	<img src="<?php echo Yii::app()->request->baseUrl; ?>/css/login.jpg" alt="Login Image">
</div>
<div class="form-container">
	<h2>LOGIN FORM</h2>

	<?php echo CHtml::beginForm(Yii::app()->createUrl('site/login'), 'post'); ?>

	<?php if(Yii::app()->user->hasFlash('error')): ?>
		<div class="error-message" style="color:red; margin-bottom:15px;">
			<?php echo Yii::app()->user->getFlash('error'); ?>
		</div>
	<?php endif; ?>

	<div class="input-group">
		<?php echo CHtml::activeLabel($model, 'role'); ?>
		<div class="input-field">
			<i class="fa-solid fa-address-book"></i>
			<?php 
			echo CHtml::activeDropDownList($model, 'role', array(
				'' => 'Select Role',
				'Admin' => 'Admin',
				'Petugas_pendaftaran' => 'Petugas Pendaftaran',
				'Dokter' => 'Dokter',
				'Kasir' => 'Kasir',
			), array('id'=>'role', 'required'=>true)); 
			?>
		</div>
		<?php echo CHtml::error($model, 'role', array('class' => 'errorMessage')); ?>
	</div>

	<div class="input-group">
		<?php echo CHtml::activeLabel($model, 'username'); ?>
		<div class="input-field">
			<i class="fa fa-user"></i>
			<?php echo CHtml::activeTextField($model, 'username', array('placeholder'=>'Enter Username', 'required'=>true)); ?>
		</div>
		<?php echo CHtml::error($model, 'username', array('class' => 'errorMessage')); ?>
	</div>

	<div class="input-group">
		<?php echo CHtml::activeLabel($model, 'password'); ?>
		<div class="input-field">
			<i class="fa fa-lock"></i>
			<?php echo CHtml::activePasswordField($model, 'password', array('placeholder'=>'Enter Password', 'required'=>true)); ?>
		</div>
		<?php echo CHtml::error($model, 'password', array('class' => 'errorMessage')); ?>
	</div>

	<button type="submit" class="btn">Login <i class="fa fa-arrow-right"></i></button>

	<?php echo CHtml::endForm(); ?>
</div>
