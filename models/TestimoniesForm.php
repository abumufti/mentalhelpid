<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class TestimoniesForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $alias;
    public $title;
    public $comment;
    public $credits;
    public $gender;
    public $imageFile;

    public function rules()
    {
        return [
            [['alias','title','comment','gender'], 'required'],
            [['credits'], 'safe'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
            ['imageFile', 'image', 'minWidth' => 400, 'maxWidth' => 400,'minHeight' => 400, 'maxHeight' => 400], 
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $testimoni = new MuvtiTestimonies();
            $testimoni->gender = $this->gender;
            $testimoni->comment = $this->comment;
            $testimoni->alias = $this->alias;
            $testimoni->title = $this->title;
            $testimoni->credits = $this->credits;
            $testimoni->image = $this->gender =='Man' ? 'assets/img/testimonials/testimonials-man.jpg' : 'assets/img/testimonials/testimonials-woman.jpg';
            $testimoni->status = 'waiting';
            
            if($testimoni->save()){

                $testimoni = MuvtiTestimonies::findOne(["id" => $testimoni->id]);

                if(isset($this->imageFile)){
                    
                    $this->imageFile->saveAs('assets/img/testimonials/'.'testimonials-'.$testimoni->id.'.' . $this->imageFile->extension);
                    $testimoni->image = 'assets/img/testimonials/'.'testimonials-'.$testimoni->id.'.' . $this->imageFile->extension;
                    
                }else{

                    $testimoni->image = $this->gender =='Man' ? 'assets/img/testimonials/testimonials-man.jpg' : 'assets/img/testimonials/testimonials-woman.jpg';

                }

                return $testimoni->save();

            }else{

                return false;
            }
        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $testimoni = MuvtiTestimonies::findOne(["id" => $id]);
            $testimoni->comment = $this->comment;
            $testimoni->alias = $this->alias;
            $testimoni->title = $this->title;
            $testimoni->credits = $this->credits;
            $testimoni->status = 'waiting';
            
            if(isset($this->imageFile) && $this->imageFile !="" ){
                    
                $this->imageFile->saveAs('assets/img/testimonials/'.'testimonials-'.$testimoni->id.'.' . $this->imageFile->extension);
                $testimoni->image = 'assets/img/testimonials/'.'testimonials-'.$testimoni->id.'.' . $this->imageFile->extension;
                
            }
            
            return $testimoni->save();

        }

        return false;
    }
}
