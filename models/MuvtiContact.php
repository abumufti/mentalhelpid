<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "muvti_contact".
 *
 * @property int $id
 * @property string $company
 * @property string $email
 * @property string $instagram
 * @property string $phone
 * @property string $name
 * @property string $address
 * @property string $created_date
 * @property string $updated_date
 */
class MuvtiContact extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'muvti_contact';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['company', 'email', 'instagram', 'phone', 'address'], 'required'],
            [['created_date', 'updated_date'], 'safe'],
            [['company', 'email', 'instagram', 'phone', 'name'], 'string', 'max' => 200],
            [['address'], 'string', 'max' => 500],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'company' => 'Company',
            'email' => 'Email',
            'instagram' => 'Instagram',
            'phone' => 'Phone',
            'name' => 'Name',
            'address' => 'Address',
            'created_date' => 'Created Date',
            'updated_date' => 'Updated Date',
        ];
    }
}
