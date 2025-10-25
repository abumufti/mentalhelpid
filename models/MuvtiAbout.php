<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_about".
 *
 * @property int $id
 * @property string $description
 * @property string $vision
 * @property string $mission
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiAbout extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_about';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['description', 'vision', 'mission'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['description', 'vision', 'mission'], 'string', 'max' => 5000],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'description' => 'Description',
            'vision' => 'Vision',
            'mission' => 'Mission',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
