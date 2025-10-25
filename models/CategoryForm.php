<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $category
 *
 */
class CategoryForm extends Model
{
    public $name;
    public $type;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            
            [['name', 'type'], 'required'],
        ];
    }

        /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {
            
            $category = new MuvtiCategories();
            $category->type = $this->type;
            $category->name = $this->name;
            
            return $category->save();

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
            
            $category = MuvtiCategories::findOne(["id" => $id]);
            $category->type = $this->type;
            $category->name = $this->name;
            
            return $category->save();

        }

        return false;
    }

    
}
