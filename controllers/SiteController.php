<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ForgotForm;
use app\models\MuvtiServices;
use app\models\MuvtiTestimonies;
use app\models\MuvtiTeam;
use app\models\MuvtiCategories;
use app\models\MuvtiEvents;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        setlocale(LC_ALL, 'IND');
        $services = MuvtiServices::find()->asArray()->all();
        $testimonies = MuvtiTestimonies::find()->where(["status"=>"approved"])->asArray()->all();
        $teams = MuvtiTeam::find()->where(["status"=>"approved"])->asArray()->all();
        $events = MuvtiEvents::find()->where("status='approved' AND DATE(closed) >='".date("Y-m-d")."'")->asArray()->all();
        $teams_menu = MuvtiCategories::find()->where(["type"=>"tim ahli"])->asArray()->all();
        $events_menu = MuvtiCategories::find()->where(["type"=>"acara"])->asArray()->all();

        return $this->render('index',["events_menu"=>$events_menu,"events"=>$events,"teams_menu"=>$teams_menu,"services"=>$services,'teams'=>$teams, 'testimonies'=>$testimonies]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(array('kencur/index'));
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(array('kencur/index'));
        }

        $model->password = '';
        return $this->render('login', ['model' => $model,]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->redirect(array('/jahe'));
    }

        /**
     * Logout action.
     *
     * @return Response
     */
    public function actionForgot()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(array('kencur/index'));
        }

        $model = new ForgotForm();

        if ($model->load(Yii::$app->request->post())) {
            $data = $model->check($model->email);
          
            if( !is_null($data) && $this->send($data)){
                Yii::$app->session->setFlash('success', "Please Check Your Gmail."); 
            }else{
                Yii::$app->session->setFlash('error', "Email Tidak Terdaftar."); 
            }
        }

            
        return $this->render('forgot', ['model' => $model,]);
    }

    private function send($data){
        
        $send = Yii::$app->mailer->compose('send/forgot',['data' => $data])
        ->setTo($data['gmail'])
        ->setFrom('contact@mentalhelpid.com')
        ->setSubject('[Mentalhelpid] Informasi User Login Anda')
        ->send();
        
        return $send;

    }


}
