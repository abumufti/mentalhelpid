<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_services".
 *
 * @property int $id
 * @property string $icon
 * @property string $title
 * @property string $description
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiServices extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_services';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['icon', 'title', 'description'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['icon', 'title'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 5000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'icon' => 'Icon',
            'title' => 'Title',
            'description' => 'Description',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
