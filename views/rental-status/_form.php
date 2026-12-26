<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */
?>

<div class="rental-status-form admin-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'status')->textInput() ?>

    <?= Html::submitButton('Сохранить', ['class' => 'button button-accent']) ?>

    <?php ActiveForm::end(); ?>

</div>
