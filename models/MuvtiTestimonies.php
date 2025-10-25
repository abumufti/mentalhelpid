<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_testimonies".
 *
 * @property int $id
 * @property string $gender
 * @property string $alias
 * @property string $title
 * @property string $comment
 * @property string $image
 * @property string $credits
 * @property string $status
 * @property string $comments
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiTestimonies extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_testimonies';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['gender', 'alias', 'title', 'comment'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['gender'], 'string', 'max' => 10],
            [['alias', 'title', 'image'], 'string', 'max' => 100],
            [['comment', 'credits'], 'string', 'max' => 5000],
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
            'gender' => 'Gender',
            'alias' => 'Alias',
            'title' => 'Title',
            'comment' => 'Comment',
            'image' => 'Image',
            'credits' => 'Credits',
            'status' => 'Status',
            'comments' => 'Comments',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
