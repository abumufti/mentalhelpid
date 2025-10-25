<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use app\models\UserForm;
use app\models\ContactForm;
use app\models\AboutForm;
use app\models\SeoForm;
use app\models\ServicesForm;
use app\models\CategoryForm;
use app\models\TestimoniesForm;
use app\models\TeamForm;
use app\models\EventsForm;
use app\models\RejectForm;
use app\models\MuvtiUsers;
use app\models\MuvtiContact;
use app\models\MuvtiCategories;
use app\models\MuvtiServices;
use app\models\MuvtiAbout;
use app\models\MuvtiSeo;
use app\models\MuvtiTestimonies;
use app\models\MuvtiTeam;
use app\models\MuvtiEvents;

class KencurController extends Controller
{
    public $layout = 'kencur';

    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}
        $parameter = Yii::$app->request->get();
        $image = '';
        $readOnly = true;
        $model = new RejectForm();
        $reject = false;
        $label =[];
        $form_label='';
        
        $events = MuvtiEvents::find()->where("status IN ('waiting','rejected')")->asArray()->all();
        $testimonies = MuvtiTestimonies::find()->where("status IN ('waiting','rejected')")->asArray()->all();
        $teams = MuvtiTeam::find()->asArray()->where("status IN ('waiting','rejected')")->all();

        if(isset($parameter['reject'])){

            $reject = true;

            if($parameter['type']==='event'){

                $data = MuvtiEvents::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image;
                $model->label1 = $data->type;
                $model->label2 = $data->title;
                $model->label3 = date('d M Y h:i', strtotime($data->closed));
                $model->comment = $data->comments;
                $label =['Type','Title','Closed'];
                $form_label = 'Acara Rejection';

            }elseif($parameter['type']==='team'){

                $data = MuvtiTeam::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image;
                $model->label1 = $data->name;
                $model->label2 = $data->title;
                $model->label3 = $data->description;
                $model->comment = $data->comments;
                $label =['Name','Title','Description'];
                $form_label = 'Tim Ahli Rejection';

            }elseif($parameter['type']==='testimoni'){

                $data = MuvtiTestimonies::find()->where(["id" => $parameter['reject']])->One();
                $model->image = $data->image;
                $model->label1 = $data->alias;
                $model->label2 = $data->title;
                $model->label3 = $data->comment;
                $model->comment = $data->comments;
                $label =['Alias','Title','Sentence'];
                $form_label = 'Testimoni Rejection';

            }

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()){

            if(isset($parameter['reject'])){

                if($parameter['type']==='event'){

                    $data = MuvtiEvents::find()->where(["id" => $parameter['reject']])->One();
                    $data->comments = $model->comment;
                    $data->status = 'rejected';

                    if($data->save()){

                        $message = '';

                        if ($this->sendAdmin('Acara')){
                            $message = ' Email sent successfully.';
                        }else{
                            $message = ' Email sent failed.';
                        }

                        Yii::$app->session->setFlash('success', "Acara rejected successfully.".$message); 

                    }else{

                        Yii::$app->session->setFlash('error', "Acara rejected failed."); 

                    }

                }elseif($parameter['type']==='team'){

                    $data = MuvtiTeam::find()->where(["id" => $parameter['reject']])->One();
                    $data->comments = $model->comment;
                    $data->status = 'rejected';
                    if($data->save()){

                        $message = '';

                        if ($this->sendAdmin('Tim Ahli')){
                            $message = ' Email sent successfully.';
                        }else{
                            $message = ' Email sent failed.';
                        }

                        Yii::$app->session->setFlash('success', "Tim Ahli rejected successfully.".$message); 
                    }else{
                        Yii::$app->session->setFlash('error', "Team rejected failed."); 
                    }


                }elseif($parameter['type']==='testimoni'){

                    $data = MuvtiTestimonies::find()->where(["id" => $parameter['reject']])->One();
                    $data->comments = $model->comment;
                    $data->status = 'rejected';
                    if($data->save()){

                        $message = '';

                        if ($this->sendAdmin('Testimoni')){
                            $message = ' Email sent successfully.';
                        }else{
                            $message = ' Email sent failed.';
                        }

                        Yii::$app->session->setFlash('success', "Testimoni rejected successfully.".$message); 
                    }else{
                        Yii::$app->session->setFlash('error', "Testimoni rejected failed.".$message); 
                    }
                }

            }

            return $this->redirect(array('kencur/index'));

        }

        return $this->render('index',["form_label"=>$form_label,"label"=>$label,"reject"=>$reject,"readOnly"=>$readOnly,'model'=>$model,'events'=>$events,'testimonies'=>$testimonies,'teams'=>$teams]);
    }

    public function actionSeo()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $seo = MuvtiSeo::find()->asArray()->all();
        $model = new SeoForm();
        $readOnly = true;
        $submit="Save";
        $id="xyz";
        $imagePath='';

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $id="id";
            $data = MuvtiSeo::findOne(["id" => $parameter['edit']]);
            $model->title=$data->title;
            $model->description=$data->description;
            $model->keywords=$data->keywords; 
           
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    Yii::$app->session->setFlash('success', "SEO updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "SEO updated failed."); 
                }

                return $this->redirect(array('/seo'));

            }

        }
        
        return $this->render('seo',['submit'=>$submit,'seo'=>$seo, "model"=>$model,"id"=>$id,"readOnly"=>$readOnly]);
    }

    public function actionContact()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $contacts = MuvtiContact::find()->asArray()->all();
        $model = new ContactForm();
        $readOnly = true;
        $submit="Save";

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $data = MuvtiContact::findOne(["id" => $parameter['edit']]);
            $model->company=$data->company;
            $model->email=$data->email;
            $model->instagram=$data->instagram; 
            $model->phone=$data->phone; 
            $model->name=$data->name; 
            $model->address=$data->address; 
           
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            if(isset($parameter['edit'])){

                if($model->load(Yii::$app->request->post()) && $model->update()){

                    Yii::$app->session->setFlash('success', "Kontak updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Kontak updated failed."); 
                }

                return $this->redirect(array('/contact'));

            }

        }
        
        return $this->render('contact',['submit'=>$submit,'contacts'=>$contacts,"model"=>$model,"readOnly"=>$readOnly]);
    }

    public function actionServices()
    {
        
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $services = MuvtiServices::find()->asArray()->all();
        $submit = "Save";
        $id="id";
        $readOnly = false;
        $model = new ServicesForm();

        if(isset($parameter['edit'])){

            $submit = "Update";
            $data = MuvtiServices::findOne(["id" => $parameter['edit']]);
            $model->icon=$data->icon;
            $model->title=$data->title; 
            $model->description=$data->description; 
           
        }elseif(isset($parameter['delete'])){
            $submit = "Remove";
            $readOnly = true;
            $id="#";
            $data = MuvtiServices::findOne(["id" => $parameter['delete']]); 
            $model->icon=$data->icon;
            $model->title=$data->title; 
            $model->description=$data->description;

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['delete'])){
            
                if(MuvtiServices::findOne(["id" => $parameter['delete']])->delete()){

                    Yii::$app->session->setFlash('success', "Service removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Service removed failed."); 
                }

                return $this->redirect(array('/services'));

            }elseif(isset($parameter['edit'])){

                if($model->load(Yii::$app->request->post()) && $model->update($parameter['edit'])){

                    Yii::$app->session->setFlash('success', "Service updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Service updated failed."); 
                }

                return $this->redirect(array('/services'));

            }else{

                if(!MuvtiServices::findOne(["title" => $form["ServicesForm"]["title"]]) && $model->insert()){

                    Yii::$app->session->setFlash('success', "Service created successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Service already exists."); 
                }
    
                return $this->refresh();

            }

        }

        return $this->render('services', ['readOnly'=>$readOnly, "id"=>$id,'model'=>$model,'services'=>$services, 'submit'=>$submit]);
    }
    
    public function actionUser()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $users = MuvtiUsers::find()->asArray()->all();
        $role = MuvtiCategories::find()->where(["type"=>"role"])->asArray()->all();
        $status = MuvtiCategories::find()->where(["type"=>"status"])->asArray()->all();
        $submit = "Save";
        $dList = [];
        $sList = [];
        $readOnly = false;
        $model = new UserForm();

        foreach ($role as $r =>$value) {
            $dList[$value['name']]=$value['name'];
        }

        foreach ($status as $r =>$value) {
            $sList[$value['name']]=$value['name'];
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $data = MuvtiUsers::findOne(["id" => $parameter['edit']]);
            $model->email=$data->email;
            $model->gmail=$data->gmail;
            $model->password=$data->password; 
            $model->role=$data->role; 
            $model->status=$data->status == false ? 'Inactive' : 'Active'; 
           
        }elseif(isset($parameter['delete'])){
            $submit = "Remove";
            $readOnly = true;
            $data = MuvtiUsers::findOne(["id" => $parameter['delete']]); 
            $model->email=$data->email;
            $model->gmail=$data->gmail;
            $model->password=$data->password; 
            $model->role=$data->role;
            $model->status=$data->status == false ? 'Inactive' : 'Active';

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['delete'])){
            
                if(MuvtiUsers::findOne(["email" => $form["UserForm"]["email"]])->delete()){

                    Yii::$app->session->setFlash('success', "User removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "User removed failed."); 
                }

                return $this->redirect(array('/user'));

            }elseif(isset($parameter['edit'])){

                if($model->load(Yii::$app->request->post()) && $model->update($parameter['edit'])){

                    Yii::$app->session->setFlash('success', "User updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "User updated failed."); 
                }

                return $this->redirect(array('/user'));

            }else{
                
                if(!MuvtiUsers::findOne(["email" => $form["UserForm"]["email"]]) && $model->insert()){

                    Yii::$app->session->setFlash('success', "User created successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "User already exists."); 
                }
    
                return $this->refresh();

            }

        }

        return $this->render('user', ['readOnly'=>$readOnly,'sList' => $sList,'dList' => $dList,'model'=>$model,'users'=>$users, 'submit'=>$submit]);

    }

    public function actionAbout()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $about = MuvtiAbout::find()->asArray()->all();
        $model = new AboutForm();
        $readOnly = true;
        $submit="Save";
        $id="xyz";

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $id="id";
            $data = MuvtiAbout::findOne(["id" => $parameter['edit']]);
            $model->description=$data->description;
            $model->mission=$data->mission;
            $model->vision=$data->vision; 
           
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['edit'])){

                if($model->load(Yii::$app->request->post()) && $model->update($parameter['edit'])){

                    Yii::$app->session->setFlash('success', "Tentang Kami updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Tentang Kami updated failed."); 
                }

                return $this->redirect(array('/about'));

            }

        }
        
        return $this->render('about',['submit'=>$submit,'about'=>$about,"model"=>$model,"id"=>$id,"readOnly"=>$readOnly]);
    }

    public function actionCategory()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $categories = MuvtiCategories::find()->where("type IN ('tim ahli','acara')")->orderBy(['type' => SORT_ASC])->asArray()->all();
        $role = MuvtiCategories::find()->select('type')->distinct()->where("type IN ('acara','tim ahli')")->orderBy(['type' => SORT_ASC])->asArray()->all();
        $submit = "Save";
        $dList = [];
        $readOnly = false;
        $model = new CategoryForm();

        foreach ($role as $r =>$value) {
            $dList[$value['type']]=ucfirst($value['type']);
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $data = MuvtiCategories::findOne(["id" => $parameter['edit']]);
            $model->type = $data->type;
            $model->name = $data->name;
           
        }elseif(isset($parameter['delete'])){
            $submit = "Remove";
            $readOnly = true;
            $data = MuvtiCategories::findOne(["id" => $parameter['delete']]); 
            $model->type = $data->type;
            $model->name = $data->name;

        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $form = Yii::$app->request->post();

            if(isset($parameter['delete'])){
            
                if(MuvtiCategories::findOne(["id" =>$parameter['delete']])->delete()){

                    Yii::$app->session->setFlash('success', "Category removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Category removed failed."); 
                }

                return $this->redirect(array('/category'));

            }elseif(isset($parameter['edit'])){

                if($model->load(Yii::$app->request->post()) && $model->update($parameter['edit'])){

                    Yii::$app->session->setFlash('success', "Category updated successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Category updated failed."); 
                }

                return $this->redirect(array('/category'));

            }else{

                if(!MuvtiCategories::findOne(["name" => $form["CategoryForm"]["name"],"type" => $form["CategoryForm"]["type"]]) && $model->insert()){

                    Yii::$app->session->setFlash('success', "Category created successfully."); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Category already exists."); 
                }
    
                return $this->refresh();

            }

        }

        return $this->render('category', ['readOnly'=>$readOnly, 'dList' => $dList,'model'=>$model,'categories'=>$categories, 'submit'=>$submit]);

    }

    // ADMININSTRATOR
    public function actionEvent()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $role = MuvtiCategories::find()->where(["type"=>"acara"])->asArray()->all();
        $model = new EventsForm();
        $model->closed = date('Y-m-d H:i');
        $dList = [];
        $pList = ['Google Form'=>'Google Form','Whatsapp'=>'Whatsapp'];
        $submit="Save";
        $readOnly=false;
        $imagePath='';
        $id="id";
        $cFile='d-block';
        $cTrash = 'd-none';
        $cImage='d-none';
        $cButton = 'd-none';
        $events = MuvtiEvents::find()->asArray()->all();

        foreach ($role as $r =>$value) {
            $dList[$value['name']]=$value['name'];
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';
            $cImage='d-none';
            $cTrash = 'd-none';
            $cButton = 'd-none';
            $data = MuvtiEvents::findOne(["id" => $parameter['edit']]);
            $model->type=$data->type;
            $model->title=$data->title;
            $model->closed=$data->closed;  
            $model->register=$data->register;
            $model->platform=$data->platform;
            $imagePath = $data->image;

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cImage = 'd-block';
            $cFile = 'd-none';
            $cButton = 'd-none';
            $id="xyz";
            $data = MuvtiEvents::findOne(["id" => $parameter['delete']]);
            $model->type=$data->type;
            $model->title=$data->title;
            $model->closed=$data->closed; 
            $model->register=$data->register;
            $model->platform=$data->platform;
            $imagePath = $data->image;

        }elseif(isset($parameter['approve'])){

            $data = MuvtiEvents::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Acara approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Acara approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if (Yii::$app->request->isPost){

            $form = Yii::$app->request->post();
            $model->type = $form["EventsForm"]["type"];
            $model->title = $form["EventsForm"]["title"];
            $model->closed = $form["EventsForm"]["closed"];
            $model->register = $form["EventsForm"]["register"];
            $model->platform = $form["EventsForm"]["platform"];
         
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if(isset($parameter['delete'])){
            
                $data = MuvtiEvents::findOne(["id" => $parameter['delete']]);

                $unlink = true;
                if($data->image != '-'){
                    
                    $unlink = unlink($data->image);

                }

                if($unlink && $data->delete()){

                    Yii::$app->session->setFlash('success', "Event removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Event removed failed."); 
                }

                return $this->redirect(array('/event'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    $message = '';

                    if ($this->sendSuper('Acara')){
                        $message = ' Email sent successfully.';
                    }else{
                        $message = ' Email sent failed.';
                    }

                    Yii::$app->session->setFlash('success', "Acara updated successfully.".$message); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Acara updated failed."); 
                }

                return $this->redirect(array('/event'));

            }else{

                $model->scenario = 'create';

                if($model->insert()) {

                    $message = '';

                    if ($this->sendSuper('Acara')){
                        $message = ' Email sent successfully.';
                    }else{
                        $message = ' Email sent failed.';
                    }
                    
                    Yii::$app->session->setFlash('success', "Acara created successfully.".$message); 
                    return $this->refresh();
                }

            }
        }

        return $this->render('event', ['cTrash'=>$cTrash,'id'=>$id,'dList'=>$dList,'pList'=>$pList,'cButton'=>$cButton,'cFile'=>$cFile,'cImage'=>$cImage,'imagePath'=>$imagePath,'model' => $model,'submit'=>$submit,"readOnly"=>$readOnly,'events'=>$events]);

    }

    public function actionTestimoni()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();

        $model = new TestimoniesForm();
        $role = MuvtiCategories::find()->where(["type"=>"gender"])->asArray()->all();
        $submit="Save";
        $readOnly=false;
        $dList = [];
        $imagePath='';
        $cFile='d-block';
        $cImage='d-none';
        $cTrash = 'd-none';
        $cButton = 'd-none';
        $testimonies = MuvtiTestimonies::find()->asArray()->all();

        foreach ($role as $r =>$value) {
            $dList[$value['name']]=$value['name'];
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';
            $cImage='d-none';
            $cTrash = 'd-none';
            $cButton = 'd-none';
            $data = MuvtiTestimonies::findOne(["id" => $parameter['edit']]);
            $model->gender=$data->gender;
            $model->alias=$data->alias;
            $model->title=$data->title;
            $model->comment=$data->comment; 
            $model->credits=$data->credits; 
            $imagePath = $data->image;

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cImage = 'd-block';
            $cFile = 'd-none';
            $cButton = 'd-none';
            $data = MuvtiTestimonies::findOne(["id" => $parameter['delete']]);
            $model->gender=$data->gender;
            $model->alias=$data->alias;
            $model->title=$data->title;
            $model->comment=$data->comment; 
            $model->credits=$data->credits; 
            $imagePath = $data->image;

        }elseif(isset($parameter['approve'])){

            $data = MuvtiTestimonies::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Testimoni approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Testimoni approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if (Yii::$app->request->isPost) {

            $form = Yii::$app->request->post();
            $model->alias = $form["TestimoniesForm"]["alias"];
            $model->title = $form["TestimoniesForm"]["title"];
            $model->comment = $form["TestimoniesForm"]["comment"];
            $model->gender = $form["TestimoniesForm"]["gender"];
            $model->credits = $form["TestimoniesForm"]["credits"];
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if(isset($parameter['delete'])){
            
                $data = MuvtiTestimonies::findOne(["id" => $parameter['delete']]);
                
                $unlink = true;
                if($data->image != '-'){$unlink = unlink($data->image);}

                if($unlink && $data->delete()){

                    Yii::$app->session->setFlash('success', "Testimoni removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Testimoni removed failed."); 
                }

                return $this->redirect(array('/testimoni'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    $message = '';

                    if ($this->sendSuper('Testimoni')){
                        $message = ' Email sent successfully.';
                    }else{
                        $message = ' Email sent failed.';
                    }

                    Yii::$app->session->setFlash('success', "Testimoni updated successfully.".$message); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Testimoni updated failed."); 
                }

                return $this->redirect(array('/testimoni'));

            }else{

                if($model->insert()) {

                    $message = '';

                    if ($this->sendSuper('Tim Ahli')){
                        $message = ' Email sent successfully.';
                    }else{
                        $message = ' Email sent failed.';
                    }

                    Yii::$app->session->setFlash('success', "Testimoni created successfully.".$message); 
                    return $this->refresh();
                }

            }
        }

        return $this->render('testimoni', ['cTrash'=>$cTrash,'cButton'=>$cButton,'cFile'=>$cFile,'cImage'=>$cImage,'imagePath'=>$imagePath,'dList' => $dList,'model' => $model,'submit'=>$submit,"readOnly"=>$readOnly,'testimonies'=>$testimonies]);

    }

    public function actionTeam()
    {
        if (Yii::$app->user->isGuest) {return $this->goHome();}

        $parameter = Yii::$app->request->get();
        $role = MuvtiCategories::find()->where(["type"=>"tim ahli"])->asArray()->all();
        $model = new TeamForm();
        
        $dList = [];
        $submit="Save";
        $readOnly=false;
        $imagePath='';
        $id="id";
        $cFile='d-block';
        $cImage='d-none';
        $cTrash = 'd-none';
        $cButton = 'd-none';
        $teams = MuvtiTeam::find()->asArray()->all();

        foreach ($role as $r =>$value) {
            $dList[$value['name']]=$value['name'];
        }

        if(isset($parameter['edit'])){

            $submit = "Update";
            $readOnly = false;
            $cFile='d-block';
            $cImage='d-none';
            $cTrash = 'd-none';
            $cButton = 'd-none';
            $data = MuvtiTeam::findOne(["id" => $parameter['edit']]);
            $model->name=$data->name;
            $model->title=$data->title;
            $model->description=$data->description;  
            $imagePath = $data->image;

        }elseif(isset($parameter['delete'])){

            $submit = "Remove";
            $readOnly = true;
            $cImage = 'd-block';
            $cFile = 'd-none';
            $cButton = 'd-none';
            $id="xyz";
            $data = MuvtiTeam::findOne(["id" => $parameter['delete']]);
            $model->name=$data->name;
            $model->title=$data->title;
            $model->description=$data->description;
            $imagePath = $data->image;

        }elseif(isset($parameter['approve'])){

            $data = MuvtiTeam::findOne(["id" => $parameter['approve']]);
            $data->status='approved';
            
            if($data->save()){
                Yii::$app->session->setFlash('success', "Tim Ahli approved successfully."); 
                
            }else{
                Yii::$app->session->setFlash('error', "Tim Ahli approved failed."); 
            }

            return $this->redirect(array('kencur/index'));

        }

        if (Yii::$app->request->isPost) {

            $form = Yii::$app->request->post();
            $model->name = $form["TeamForm"]["name"];
            $model->title = $form["TeamForm"]["title"];
            $model->description = $form["TeamForm"]["description"];
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');

            if(isset($parameter['delete'])){
            
                $data = MuvtiTeam::findOne(["id" => $parameter['delete']]);
                
                $unlink = true;
                if($data->image != '-'){
                    
                    $unlink = unlink($data->image);

                }

                if($unlink && $data->delete()){

                    Yii::$app->session->setFlash('success', "Tim Ahli removed successfully."); 
                
                }else{

                    Yii::$app->session->setFlash('error', "Tim Ahli removed failed."); 
                }

                return $this->redirect(array('/team'));

            }elseif(isset($parameter['edit'])){

                if($model->update($parameter['edit'])){

                    $message = '';

                    if ($this->sendSuper('Tim Ahli')){
                        $message = ' Email sent successfully.';
                    }else{
                        $message = ' Email sent failed.';
                    }

                    Yii::$app->session->setFlash('success', "Tim Ahli updated successfully.".$message); 
                    
                }else{
    
                    Yii::$app->session->setFlash('error', "Tim Ahli updated failed."); 
                }

                return $this->redirect(array('/team'));

            }else{

                $model->scenario = 'create';
                $message = '';

                if ($this->sendSuper('Tim Ahli')){
                    $message = ' Email sent successfully.';
                }else{
                    $message = ' Email sent failed.';
                }

                if($model->insert()) {
                    Yii::$app->session->setFlash('success', "Tim Ahli created successfully.".$message); 
                    return $this->refresh();
                }

            }
        }

        return $this->render('team', ['cTrash'=>$cTrash,'id'=>$id,'dList'=>$dList,'cButton'=>$cButton,'cFile'=>$cFile,'cImage'=>$cImage,'imagePath'=>$imagePath,'model' => $model,'submit'=>$submit,"readOnly"=>$readOnly,'teams'=>$teams]);

    }

    private function sendSuper($subject){

        $users = MuvtiUsers::find()->where(["role"=>"Super Admin"])->asArray()->all();
        $events = MuvtiEvents::find()->where("status = 'waiting'")->asArray()->all();
        $testimonies = MuvtiTestimonies::find()->where("status = 'waiting'")->asArray()->all();
        $teams = MuvtiTeam::find()->asArray()->where("status = 'waiting'")->all();

        $messages = [];

        foreach ($users as $r =>$value) {
            $messages[] = Yii::$app->mailer->compose('send/approval',['events'=>$events,'testimonies'=>$testimonies,'teams'=>$teams])
            ->setFrom(Yii::$app->user->identity->email)
            ->setTo($value['gmail'])
            ->setSubject('[Mentalhelpid] Data '.$subject.' Menunggu Persetujuan Anda');
        }
        
        return Yii::$app->mailer->sendMultiple($messages);

    }

    private function sendAdmin($subject){

        $users = MuvtiUsers::find()->where(["role"=>"Admin"])->asArray()->all();
        $events = MuvtiEvents::find()->where("status = 'rejected' ")->asArray()->all();
        $testimonies = MuvtiTestimonies::find()->where("status = 'rejected' ")->asArray()->all();
        $teams = MuvtiTeam::find()->asArray()->where("status ='rejected' ")->all();

        $messages = [];

        foreach ($users as $r =>$value) {
            $messages[] = Yii::$app->mailer->compose('send/rejection',['events'=>$events,'testimonies'=>$testimonies,'teams'=>$teams])
            ->setFrom(Yii::$app->user->identity->email)
            ->setTo($value['gmail'])
            ->setSubject('[Mentalhelpid] Data '.$subject.' Ditolak Oleh Super Administrator');
        }
        
        return Yii::$app->mailer->sendMultiple($messages);

    }

}
