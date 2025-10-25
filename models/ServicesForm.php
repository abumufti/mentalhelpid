<?php

namespace app\models;

use Yii;
use yii\base\Model;


class ServicesForm extends Model
{
    public $description;
    public $icon;
    public $title;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['description', 'icon','title'], 'required'],
        ];
    }

    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function update($id)
    {
        if ($this->validate()) {
            
            $about = MuvtiServices::findOne(["id" => $id]);
            $about->description = $this->description;
            $about->icon = $this->icon;
            $about->title = $this->title;
            
            return $about->save();

        }

        return false;
    }

        /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {
            
            $about = new MuvtiServices();
            $about->description = $this->description;
            $about->icon = $this->icon;
            $about->title = $this->title;
            
            return $about->save();

        }

        return false;
    }

    
}
