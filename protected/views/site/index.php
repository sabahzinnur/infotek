<?php
/* @var $this SiteController */

$this->pageTitle=Yii::app()->name;
?>

<h1>Welcome to <i><?php echo CHtml::encode(Yii::app()->name); ?></i></h1>

<p>Welcome to the Library Management System. Here you can manage authors, books, and subscriptions.</p>

<div style="margin-top: 20px;">
    <h3>Quick Links:</h3>
    <ul>
        <li><?php echo CHtml::link('Manage Authors', array('author/index')); ?> - View and manage the list of authors.</li>
        <li><?php echo CHtml::link('Manage Books', array('book/index')); ?> - View and manage the collection of books.</li>
        <li><?php echo CHtml::link('Top 10 Authors', array('author/top')); ?> - View the most productive authors.</li>
    </ul>
</div>

<?php if(Yii::app()->user->isGuest): ?>
    <p>Please <?php echo CHtml::link('login', array('site/login')); ?> to create or edit records.</p>
<?php endif; ?>