<div class="form">

<?php $form=$this->beginWidget('CActiveForm', array(
	'id'=>'book-form',
	'enableAjaxValidation'=>false,
    'htmlOptions'=>array('enctype'=>'multipart/form-data'),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model,'title'); ?>
		<?php echo $form->textField($model,'title',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'title'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'year'); ?>
		<?php echo $form->textField($model,'year'); ?>
		<?php echo $form->error($model,'year'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'description'); ?>
		<?php echo $form->textArea($model,'description',array('rows'=>6, 'cols'=>50)); ?>
		<?php echo $form->error($model,'description'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'isbn'); ?>
		<?php echo $form->textField($model,'isbn',array('size'=>60,'maxlength'=>255)); ?>
		<?php echo $form->error($model,'isbn'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model,'image_file'); ?>
		<?php echo $form->fileField($model,'image_file'); ?>
		<?php echo $form->error($model,'image_file'); ?>
        <?php if(!$model->isNewRecord && $model->cover_image): ?>
            <div>Current image: <?php echo CHtml::image(Yii::app()->baseUrl . '/images/' . $model->cover_image, 'cover', array('width'=>100)); ?></div>
        <?php endif; ?>
	</div>

    <div class="row">
		<?php echo $form->labelEx($model,'author_ids'); ?>
        <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ccc; padding: 5px;">
		    <?php echo $form->checkBoxList($model,'author_ids', CHtml::listData(Author::model()->findAll(), 'id', 'full_name')); ?>
        </div>
		<?php echo $form->error($model,'author_ids'); ?>
	</div>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->
