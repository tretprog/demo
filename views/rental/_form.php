<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
?>

<div class="rental-form admin-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->dropDownList(ArrayHelper::map(\app\models\User::find()->all(), 'id', 'email'), ['prompt' => '—']) ?>

    <?= $form->field($model, 'bike_id')->dropDownList(ArrayHelper::map(\app\models\Bike::find()->all(), 'id', 'name'), ['prompt' => '—']) ?>

    <?= $form->field($model, 'start_time')->textInput(['placeholder' => '2026-01-31 10:00:00']) ?>

    <?= $form->field($model, 'end_time')->textInput(['placeholder' => '2026-01-31 12:00:00']) ?>

    <?= $form->field($model, 'status_id')->dropDownList(ArrayHelper::map(\app\models\RentalStatus::find()->all(), 'id', 'status'), ['prompt' => '—']) ?>

    <?= Html::submitButton('Сохранить', ['class' => 'button button-accent']) ?>

    <?php ActiveForm::end(); ?>

</div>
