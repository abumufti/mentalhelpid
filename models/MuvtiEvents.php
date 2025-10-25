<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_events".
 *
 * @property int $id
 * @property string $type
 * @property string $title
 * @property string $closed
 * @property string $platform
 * @property string $register
 * @property string $image
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiEvents extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_events';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type', 'title', 'closed', 'platform', 'register'], 'required'],
            [['closed', 'created_date', 'updated_date'], 'safe'],
            [['type', 'title', 'image'], 'string', 'max' => 200],
            [['platform', 'register'], 'string', 'max' => 5000],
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
            'type' => 'Type',
            'title' => 'Title',
            'closed' => 'Closed',
            'platform' => 'Platform',
            'register' => 'Register',
            'image' => 'Image',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
