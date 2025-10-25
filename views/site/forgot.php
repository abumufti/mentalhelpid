<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Forgot Password';
?>


    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top header-transparent">
        <div class="container d-flex align-items-center justify-content-between position-relative">

        <div class="logo">
            <a href="index.html"><img src="assets/img/logo.png" alt="mentalhelpid.com" class="img-fluid"></a>
            <h1><a href="<?= Url::toRoute('site/index'); ?>"></a></h1>
        </div>

        </div>
    </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero">
  <section class="form-login vertical-center horizontal-center" style="">

<div class="row">
    <div class="col-lg-12">
    <!-- // display success message -->
        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissable">
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
        <?php endif; ?>

        <!-- // display error message -->
        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissable">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>
        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                'inputOptions' => ['class' => 'col-lg-3 form-control'],
                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
            ],
        ]); ?>

        <?= $form->field($model, 'email')->textInput(['placeholder' => "name@mentalhelpid.com"]) ?>

        <div class="form-group">
            <div>
                <?= Html::submitButton('Kirim', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

    </section>
  </section>
  <!-- End Hero -->