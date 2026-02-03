<?php
$this->breadcrumbs=array(
	'Books'=>array('index'),
	$model->title,
);

$this->menu=array(
	array('label'=>'List Book', 'url'=>array('index')),
	array('label'=>'Create Book', 'url'=>array('create')),
	array('label'=>'Update Book', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete Book', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete','id'=>$model->id),'confirm'=>Yii::t('zii','Are you sure you want to delete this item?'))),
	array('label'=>'Manage Book', 'url'=>array('admin')),
);
?>

<h1>View Book #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'title',
		'year',
		'description',
		'isbn',
        array(
            'name'=>'cover_image',
            'type'=>'raw',
            'value'=>$model->cover_image ? CHtml::image(Yii::app()->baseUrl.'/images/'.$model->cover_image, $model->title, array('width'=>200)) : 'No Image',
        ),
        array(
            'label'=>'Authors',
            'type'=>'text',
            'value'=>implode(', ', CHtml::listData($model->authors, 'id', 'full_name')),
        ),
	),
)); ?>