<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
?>

<div class="user-form admin-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'email')->textInput() ?>

    <?= $form->field($model, 'phone')->textInput() ?>

    <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'new-password'])
        ->hint($model->isNewRecord ? null : 'Оставьте пустым, чтобы не менять') ?>

    <?= $form->field($model, 'role_id')->dropDownList(ArrayHelper::map(\app\models\Role::find()->all(), 'id', 'name'), ['prompt' => '—']) ?>

    <?= Html::submitButton('Сохранить', ['class' => 'button button-accent']) ?>

    <?php ActiveForm::end(); ?>

</div>
