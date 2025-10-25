<?php

namespace app\models;

use Yii;
use yii\base\Model;


class AboutForm extends Model
{
    public $description;
    public $vision;
    public $mission;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['description', 'vision','mission'], 'required'],
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update($id)
    {
        if ($this->validate()) {
            
            $about = MuvtiAbout::findOne(["id" => "1"]);
            $about->description = $this->description;
            $about->vision = $this->vision;
            $about->mission = $this->mission;
            
            return $about->save();

        }

        return false;
    }

    
}
