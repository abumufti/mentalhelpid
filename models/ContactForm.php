<?php

namespace app\models;

use Yii;
use yii\base\Model;


class ContactForm extends Model
{
    public $company;
    public $email;
    public $instagram;
    public $phone;
    public $name;
    public $address;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['company', 'email','instagram','phone','address'], 'required'],
            [['name'], 'safe'],
            ['email', 'email'],
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update()
    {

        if ($this->validate()) {
            
            $contact = MuvtiContact::findOne(["id" => "1"]);
            $contact->company = $this->company;
            $contact->email = $this->email;
            $contact->instagram = $this->instagram;
            $contact->phone = $this->phone;
            $contact->address = $this->address;
            $contact->name = $this->name;
            
            return $contact->save();

        }

        return false;
    }

    
}
