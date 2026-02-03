<?php

/**
 * This is the model class for table "books".
 *
 * The followings are the available columns in table 'books':
 * @property integer $id
 * @property string $title
 * @property integer $year
 * @property string $description
 * @property string $isbn
 * @property string $cover_image
 * 
 * @property Author[] $authors
 */
class Book extends CActiveRecord
{
    public $image_file;
    public $author_ids = array();

	/**
	 * @return string the associated database table name
	 */
	public function tableName()
	{
		return 'books';
	}

	/**
	 * @return array validation rules for model attributes.
	 */
	public function rules()
	{
		return array(
			array('title', 'required'),
			array('year', 'numerical', 'integerOnly'=>true),
			array('title, isbn', 'length', 'max'=>255),
			array('description', 'safe'),
            array('image_file', 'file', 'types'=>'jpg, gif, png', 'allowEmpty'=>true),
            array('author_ids', 'type', 'type'=>'array', 'allowEmpty'=>true),
			// The following rule is used by search().
			array('id, title, year, description, isbn, cover_image', 'safe', 'on'=>'search'),
		);
	}

	/**
	 * @return array relational rules.
	 */
	public function relations()
	{
		return array(
            'authors' => array(self::MANY_MANY, 'Author', 'book_author(book_id, author_id)'),
		);
	}

	/**
	 * @return array customized attribute labels (name=>label)
	 */
	public function attributeLabels()
	{
		return array(
			'id' => 'Id',
			'title' => 'Title',
			'year' => 'Year',
			'description' => 'Description',
			'isbn' => 'Isbn',
			'cover_image' => 'Cover Image',
            'image_file' => 'Upload Cover',
            'author_ids' => 'Authors',
		);
	}

	/**
	 * Retrieves a list of models based on the current search/filter conditions.
	 * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
	 */
	public function search()
	{
		$criteria=new CDbCriteria;

		$criteria->compare('id',$this->id);
		$criteria->compare('title',$this->title,true);
		$criteria->compare('year',$this->year);
		$criteria->compare('description',$this->description,true);
		$criteria->compare('isbn',$this->isbn,true);
		$criteria->compare('cover_image',$this->cover_image,true);

		return new CActiveDataProvider('Book', array(
			'criteria'=>$criteria,
		));
	}

	/**
	 * Returns the static model of the specified AR class.
	 * @return Book the static model class
	 */
	public static function model($className=__CLASS__)
	{
		return parent::model($className);
	}

    protected function afterFind() {
        parent::afterFind();
        $this->author_ids = array();
        if(!empty($this->authors)) {
            foreach($this->authors as $author) {
                $this->author_ids[] = $author->id;
            }
        }
    }

    protected function afterSave() {
        parent::afterSave();
        // Save authors relations
        if (is_array($this->author_ids)) {
            // Delete existing relations
            $command = Yii::app()->db->createCommand();
            $command->delete('book_author', 'book_id=:id', array(':id'=>$this->id));
            
            // Insert new ones
            foreach ($this->author_ids as $aid) {
                $command->insert('book_author', array(
                    'book_id'=>$this->id,
                    'author_id'=>$aid,
                ));
            }
        }

        if ($this->isNewRecord) {
            $this->sendSmsNotifications();
        }
    }

    protected function sendSmsNotifications() {
        $apiKey = getenv('SMS_PILOT_API_KEY');
        if (!$apiKey) return;

        $authorIds = $this->author_ids;
        if (empty($authorIds) || !is_array($authorIds)) return;

        $criteria = new CDbCriteria();
        $criteria->addInCondition('author_id', $authorIds);
        $subscriptions = Subscription::model()->findAll($criteria);

        if (empty($subscriptions)) return;

        $phones = array();
        foreach($subscriptions as $sub) {
            $phones[] = $sub->phone_number;
        }
        $phones = array_unique($phones);

        if (empty($phones)) return;

        $message = "New book published: " . $this->title;
        
        // SMS Pilot API
        $url = 'https://smspilot.ru/api.php';
        $params = array(
            'send' => $message,
            'to' => implode(',', $phones),
            'apikey' => $apiKey,
            'format' => 'json'
        );
        
        $query = http_build_query($params);
        // Using file_get_contents for simplicity. Ensure allow_url_fopen is On.
        @file_get_contents($url . '?' . $query);
    }
}
