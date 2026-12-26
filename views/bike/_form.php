<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
?>

<div class="bike-form admin-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput() ?>

    <?= $form->field($model, 'type_id')->dropDownList(ArrayHelper::map(\app\models\BikeType::find()->all(), 'id', 'type'), ['prompt' => '—']) ?>

    <?= $form->field($model, 'status_id')->dropDownList(ArrayHelper::map(\app\models\BikeStatus::find()->all(), 'id', 'status'), ['prompt' => '—']) ?>

    <?= $form->field($model, 'image')->textInput() ?>

    <?= Html::submitButton('Сохранить', ['class' => 'button button-accent']) ?>

    <?php ActiveForm::end(); ?>

</div>
