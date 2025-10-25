<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\UploadedFile;


class TeamForm extends Model
{
    /**
     * @var UploadedFile
     */
    public $name;
    public $title;
    public $description;
    public $imageFile;

    public function rules()
    {
        return [
            [['name','title','description'], 'required'],
            [['imageFile'], 'required', 'on' => 'create'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg'],
            ['imageFile', 'image', 'minWidth' => 600, 'maxWidth' => 600,'minHeight' => 600, 'maxHeight' => 600], 
        ];
    }

    
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function insert()
    {
        if ($this->validate()) {

            $team = new MuvtiTeam();
            $team->description = $this->description;
            $team->name = $this->name;
            $team->title = $this->title;
            $team->status = 'waiting';

            if($team->save()){

                $team = MuvtiTeam::findOne(["id" => $team->id]);

                if(isset($this->imageFile)){
                    
                    $this->imageFile->saveAs('assets/img/doctors/'.'doctors-'.$team->id.'.' . $this->imageFile->extension);
                    $team->image = 'assets/img/doctors/'.'doctors-'.$team->id.'.' . $this->imageFile->extension;
                    
                }

                return $team->save();

            }else{

                return false;
            }
        }

    }

    public function update($id)
    {
        if ($this->validate()) {
            
            $team = MuvtiTeam::findOne(["id" => $id]);;
            $team->description = $this->description;
            $team->name = $this->name;
            $team->title = $this->title;
            $team->status = 'waiting';
            
            if(isset($this->imageFile) && $this->imageFile !="" ){
                    
                $this->imageFile->saveAs('assets/img/doctors/'.'doctors-'.$team->id.'.' . $this->imageFile->extension);
                $team->image = 'assets/img/doctors/'.'doctors-'.$team->id.'.' . $this->imageFile->extension;
                
            }
            
            return $team->save();

        }

        return false;
    }
}
