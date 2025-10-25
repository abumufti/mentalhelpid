<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_team".
 *
 * @property int $id
 * @property string $name
 * @property string $title
 * @property string $description
 * @property string $image
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiTeam extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_team';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'title', 'description'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['name', 'title', 'image'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 5000],
            [['status'], 'string', 'max' => 20],
            [['comments'], 'string', 'max' => 2000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'title' => 'Title',
            'description' => 'Description',
            'image' => 'Image',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
