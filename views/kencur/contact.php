<?php

/** @var yii\web\View $this */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Dashboard-Kontak';
Yii::$app->params['active'][3]='active';

?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" >
    
    <!-- Form content -->
    <section class="content" style="padding:10px">
    <div class="container-fluid">
        <div class="row">
        <!-- left column -->
        <div class="col-md-12">
            <!-- // display success message -->
            <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-check"></i>Success!</h4>
            <?= Yii::$app->session->getFlash('success') ?>
            </div>
            <?php endif; ?>

            <!-- // display error message -->
            <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            <h4><i class="icon fa fa-times"></i>Warning</h4>
            <?= Yii::$app->session->getFlash('error') ?>
            </div>
            <?php endif; ?>
            <!-- /.card -->
            <!-- Horizontal Form -->
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Kontak</h3></div>
                <!-- /.card-header -->
                <!-- form start -->
                <?php $form = ActiveForm::begin(['class'=> "form-horizontal",
                'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                'inputOptions' => ['class' => 'col-lg-3 form-control'],
                'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
                ],
                ]); ?>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Company</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'company')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Email</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'email')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Instagram</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'instagram')->textInput(['class' => "form-control",'placeholder' => "https://www.instagram.com/mentalhelpid",'readonly'=> $readOnly])->label(false); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Phone</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'phone')->textInput(['class' => "form-control",'placeholder' => "0851-3331-7987",'readonly'=> $readOnly])->label(false); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">

                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Name</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'name')->textInput(['class' => "form-control",'readonly'=> $readOnly])->label(false); ?>
                                    </div>
                                </div>
                                <div class="form-group row">
                  	                <label class="col-sm-4 col-form-label">Adress</label>
                                    <div class="col-sm-8">
                                    <?= $form->field($model, 'address')->textArea(["class" => "form-control",'readonly'=> $readOnly,"rows"=> "4"])->label(false); ?>
                    	            </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer ">
                        <?= Html::submitButton($submit, ['class' => 'btn btn-info float-sm-right',"disabled"=>$readOnly]) ?>
                    </div>
                    <!-- /.card-footer -->
                    <?php ActiveForm::end(); ?>
            </div>
            <!-- /.card -->
        </div>
        <!--/.col (left) -->
        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

        <!-- Table content -->
        <section class="content" style="padding:10px">
      <div class="container-fluid">
	      <!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Kontak</h3>
                <div class="card-tools">
                  <button type="button" class="btn bg-info btn-sm" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th >No.</th>
                      <th >Company</th>
                      <th >Email</th>
                      <th >Instagram</th>
                      <th >Phone</th>
                      <th >Address</th>
                      <th >Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php $no=1; foreach ($contacts as $p =>$value) { ?>

                    <tr class="text-wrap" >
                      <td ><?= $no ?></td>
                      <td><?= $value['company'] ?></td>
                      <td><?= $value['email'] ?></td>
                      <td><?= $value['instagram'] ?></td>
                      <td><?= $value['name'] !='' ? $value['phone'].' ('.$value['name'].')' : $value['phone'] ?></td>
                      <td><?= $value['address'] ?></td>
                      <td ><a href="<?= Url::to(['kencur/contact', 'edit' =>$value['id']]); ?>"><i class="fas fa-edit"></i></a></td>
                    </tr>
                    <?php $no++;} ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        </div>
    </section>
    <!-- / Table content -->
</div>
