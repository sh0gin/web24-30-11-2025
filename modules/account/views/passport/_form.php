<?php

use app\models\DocType;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Passport $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="passport-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'passport_type_id')->dropDownList(DocType::getTitle(), ['prompt' => 'Выберите нужный тип документа']) ?>

    <?= $form->field($model, 'passport_another', ['options' => ['class' => 'd-none']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'passport_number')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'passport_expire')->textInput(['type' => 'date'])  ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
