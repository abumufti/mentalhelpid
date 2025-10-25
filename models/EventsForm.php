<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class EventsForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $type;
    public $title;
    public $closed;
    public $register;
    public $imageFile;
    public $platform;

    public function rules()
    {
        return [
            [['type','title','closed','register','platform'], 'required'],
            [['imageFile'], 'required', 'on' => 'create'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg']
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $event = new MuvtiEvents();
            $event->type = $this->type;
            $event->title = $this->title;
            $event->closed = $this->closed;
            $event->register =$this->platform =='Whatsapp' ? 'Whatsapp' : $this->register;
            $event->platform = $this->platform;
            $event->status = 'waiting';

            
            if($event->save()){

                $event = MuvtiEvents::findOne(["id" => $event->id]);

                if(isset($this->imageFile)){
                    
                    $this->imageFile->saveAs('assets/img/portfolio/portfolio-'.$event->id.'.' . $this->imageFile->extension);
                    $event->image = 'assets/img/portfolio/portfolio-'.$event->id.'.' . $this->imageFile->extension;
                    
                }

                return $event->save();

            }else{

                return false;
            }
        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $event = MuvtiEvents::findOne(["id" => $id]);
            $event->type = $this->type;
            $event->title = $this->title;
            $event->closed = $this->closed;
            $event->register = $this->platform =='Whatsapp' ? 'Whatsapp' : $this->register;
            $event->platform = $this->platform;
            $event->status = 'waiting';

            if(isset($this->imageFile) && $this->imageFile !="" ){
                    
                $this->imageFile->saveAs('assets/img/portfolio/portfolio-'.$event->id.'.' . $this->imageFile->extension);
                $event->image = 'assets/img/portfolio/portfolio-'.$event->id.'.' . $this->imageFile->extension;
                                    
            }
            
            return $event->save();

        }

        return false;
    }
}
