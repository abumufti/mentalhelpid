<?php

namespace app\models;

use Yii;
use yii\base\Model;


class RejectForm extends Model
{
    public $label1;
    public $label2;
    public $label3;
    public $image;
    public $comment;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['comment'], 'required'],
        ];
    }
    
}
