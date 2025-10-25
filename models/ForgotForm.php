<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class ForgotForm extends Model
{
    public $email;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['email'], 'required'],
            ['email', 'email'],
        ];
    }

    public function check($email){

        $data=[];

        if ($this->validate()) {
            $data = MuvtiUsers::find()->asArray()
            ->where(["email"=>$email])
            ->orWhere(["gmail"=>$email])
            ->one();
        }

        return $data;

    }

}
