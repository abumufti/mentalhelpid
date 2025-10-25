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
class UserForm extends Model
{
    public $email;
    public $gmail;
    public $password;
    public $role;
    public $status;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['email', 'password','role','status','gmail'], 'required'],
            [['email','gmail'], 'email'],
        ];
    }

        /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {
            
            $user = new MuvtiUsers();
            $user->role = $this->role;
            $user->username = $this->email;
            $user->email = $this->email;
            $user->gmail = $this->gmail;
            $user->password = $this->password;
            $user->authKey = '-';
            $user->accessToken = '-';
            $user->status = $this->status =='Active' ? true : false;
            
            return $user->save();

        }

        return false;
    }

            /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update($id)
    {
        if ($this->validate()) {
            
            $user = MuvtiUsers::findOne(["id" => $id]);
            $user->role = $this->role;
            $user->username = $this->email;
            $user->email = $this->email;
            $user->gmail = $this->gmail;
            $user->password = $this->password;
            $user->authKey = '-';
            $user->accessToken = '-';
            $user->status = $this->status == 'Active' ? true : false;
            
            return $user->save();

        }

        return false;
    }

    
}
