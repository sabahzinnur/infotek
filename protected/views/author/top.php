<?php
$this->breadcrumbs=array(
	'Authors'=>array('index'),
	'Top 10',
);

$this->menu=array(
	array('label'=>'List Author', 'url'=>array('index')),
	array('label'=>'Create Author', 'url'=>array('create')),
);
?>

<h1>Top 10 Authors in <?php echo CHtml::encode($year); ?></h1>

<div class="form">
    <form method="get" action="<?php echo $this->createUrl('top'); ?>">
        <label>Select Year:</label>
        <input type="number" name="year" value="<?php echo CHtml::encode($year); ?>" />
        <input type="submit" value="Filter" />
    </form>
</div>

<?php if(empty($authors)): ?>
    <p>No authors found for this year.</p>
<?php else: ?>
    <table class="items">
        <thead>
            <tr>
                <th>Author</th>
                <th>Books Count</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($authors as $author): ?>
            <tr>
                <td><?php echo CHtml::link(CHtml::encode($author['full_name']), array('view', 'id'=>$author['id'])); ?></td>
                <td><?php echo CHtml::encode($author['book_count']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
