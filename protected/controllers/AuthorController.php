<?php

class AuthorController extends Controller
{
	/**
	 * @var string the default layout for the views. Defaults to '//layouts/column2', meaning
	 * using two-column layout. See 'protected/views/layouts/column2.php'.
	 */
	public $layout='//layouts/column2';

	/**
	 * @var CActiveRecord the currently loaded data model instance.
	 */
	private $_model;

	/**
	 * @return array action filters
	 */
	public function filters()
	{
		return array(
			'accessControl', // perform access control for CRUD operations
		);
	}

	/**
	 * Specifies the access control rules.
	 * This method is used by the 'accessControl' filter.
	 * @return array access control rules
	 */
	public function accessRules()
	{
		return array(
			array('allow',  // allow all users to perform 'index' and 'view' actions
				'actions'=>array('index','view', 'subscribe', 'top'),
				'users'=>array('*'),
			),
			array('allow', // allow authenticated user to perform 'create', 'update', 'admin', 'delete' actions
				'actions'=>array('create','update','admin','delete'),
				'users'=>array('@'),
			),
			array('deny',  // deny all users
				'users'=>array('*'),
			),
		);
	}

	/**
	 * Displays a particular model.
	 */
	public function actionView()
	{
        $subscription = new Subscription;
        $subscription->author_id = isset($_GET['id']) ? $_GET['id'] : 0;
		$this->render('view',array(
			'model'=>$this->loadModel(),
            'subscription'=>$subscription,
		));
	}

    public function actionSubscribe()
    {
        $subscription=new Subscription;
        if(isset($_POST['Subscription']))
        {
            $subscription->attributes=$_POST['Subscription'];
            if($subscription->save()) {
                Yii::app()->user->setFlash('success', "Subscribed successfully!");
                $this->redirect(array('view','id'=>$subscription->author_id));
            }
        }
        
        // If validation failed, render view with errors
        $model = Author::model()->findByPk($subscription->author_id);
        if($model === null)
             throw new CHttpException(404,'The requested page does not exist.');

        $this->render('view',array(
            'model'=>$model,
            'subscription'=>$subscription,
        ));
    }

	/**
	 * Creates a new model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionCreate()
	{
		$model=new Author;

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Author']))
		{
			$model->attributes=$_POST['Author'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('create',array(
			'model'=>$model,
		));
	}

	/**
	 * Updates a particular model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 */
	public function actionUpdate()
	{
		$model=$this->loadModel();

		// Uncomment the following line if AJAX validation is needed
		// $this->performAjaxValidation($model);

		if(isset($_POST['Author']))
		{
			$model->attributes=$_POST['Author'];
			if($model->save())
				$this->redirect(array('view','id'=>$model->id));
		}

		$this->render('update',array(
			'model'=>$model,
		));
	}

	/**
	 * Deletes a particular model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 */
	public function actionDelete()
	{
		if(Yii::app()->request->isPostRequest)
		{
			// we only allow deletion via POST request
			$this->loadModel()->delete();

			// if AJAX request (triggered by deletion via admin grid view), we should not redirect the browser
			if(!isset($_GET['ajax']))
				$this->redirect(array('index'));
		}
		else
			throw new CHttpException(400,'Invalid request. Please do not repeat this request again.');
	}

    public function actionTop()
    {
        $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
        
        $sql = "
            SELECT a.id, a.full_name, COUNT(ba.book_id) as book_count
            FROM authors a
            JOIN book_author ba ON a.id = ba.author_id
            JOIN books b ON ba.book_id = b.id
            WHERE b.year = :year
            GROUP BY a.id
            ORDER BY book_count DESC
            LIMIT 10
        ";
        
        $command = Yii::app()->db->createCommand($sql);
        $command->bindParam(':year', $year, PDO::PARAM_INT);
        $authors = $command->queryAll();

        $this->render('top',array(
            'authors'=>$authors,
            'year'=>$year,
        ));
    }

	/**
	 * Lists all models.
	 */
	public function actionIndex()
	{
		$dataProvider=new CActiveDataProvider('Author');
		$this->render('index',array(
			'dataProvider'=>$dataProvider,
		));
	}

	/**
	 * Manages all models.
	 */
	public function actionAdmin()
	{
		$model=new Author('search');
		$model->unsetAttributes();  // clear any default values
		if(isset($_GET['Author']))
			$model->attributes=$_GET['Author'];

		$this->render('admin',array(
			'model'=>$model,
		));
	}

	/**
	 * Returns the data model based on the primary key given in the GET variable.
	 * If the data model is not found, an HTTP exception will be raised.
	 */
	public function loadModel()
	{
		if($this->_model===null)
		{
			if(isset($_GET['id']))
				$this->_model=Author::model()->findbyPk($_GET['id']);
			if($this->_model===null)
				throw new CHttpException(404,'The requested page does not exist.');
		}
		return $this->_model;
	}

	/**
	 * Performs the AJAX validation.
	 * @param CModel the model to be validated
	 */
	protected function performAjaxValidation($model)
	{
		if(isset($_POST['ajax']) && $_POST['ajax']==='author-form')
		{
			echo CActiveForm::validate($model);
			Yii::app()->end();
		}
	}
}