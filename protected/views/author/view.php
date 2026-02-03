<?php
$this->breadcrumbs=array(
	'Authors'=>array('index'),
	$model->id,
);

$this->menu=array(
	array('label'=>'List Author', 'url'=>array('index')),
	array('label'=>'Create Author', 'url'=>array('create')),
	array('label'=>'Update Author', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Author', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>Yii::t('zii','Are you sure you want to delete this item?'))),
	array('label'=>'Manage Author', 'url'=>array('admin')),
);
?>

<h1>View Author #<?php echo $model->id; ?></h1>

<?php if(Yii::app()->user->hasFlash('success')): ?>
    <div class="flash-success" style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 10px;">
        <?php echo Yii::app()->user->getFlash('success'); ?>
    </div>
<?php endif; ?>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'full_name',
	),
)); ?>

<div class="form" style="margin-top: 20px; border-top: 1px solid #ccc; padding-top: 20px;">
    <h3>Subscribe to SMS updates</h3>
    <?php $form=$this->beginWidget('CActiveForm', array(
        'id'=>'subscription-form',
        'action'=>array('subscribe'),
    )); ?>
    
    <?php echo $form->errorSummary($subscription); ?>
    <?php echo $form->hiddenField($subscription, 'author_id', array('value'=>$model->id)); ?>
    
    <div class="row">
        <?php echo $form->labelEx($subscription,'phone_number'); ?>
        <?php echo $form->textField($subscription,'phone_number'); ?>
        <?php echo $form->error($subscription,'phone_number'); ?>
    </div>
    
    <div class="row buttons">
        <?php echo CHtml::submitButton('Subscribe'); ?>
    </div>
    
    <?php $this->endWidget(); ?>
</div>