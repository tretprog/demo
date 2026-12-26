<?php

/** @var yii\web\View $this */
/** @var app\models\User $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация — ЭкоХод';
$this->params['bodyClass'] = 'page-form';
$field = require Yii::getAlias('@app/views/common/_fields.php');
?>
<main class="centered">
    <div class="panel">
        <h1 class="heading-md">Регистрация</h1>

        <?php $form = ActiveForm::begin(['id' => 'register-form', 'options' => ['class' => 'stack-md']]) ?>

            <?= $form->field($model, 'email', $field('mail'))
                ->input('email', ['placeholder' => 'anna@ecohod.ru']) ?>

            <?= $form->field($model, 'phone', $field('call'))
                ->input('tel', ['placeholder' => '+7 900 000-00-00', 'maxlength' => 20]) ?>

            <?= $form->field($model, 'password', $field('lock', true))->label('Придумайте пароль')
                ->passwordInput(['placeholder' => 'Минимум 8 символов', 'autocomplete' => 'new-password']) ?>

            <?= Html::submitButton('Зарегистрироваться', ['class' => 'button button-accent button-block']) ?>

            <p class="text form-footer">Уже есть аккаунт? <?= Html::a('Войти', ['/site/login'], ['class' => 'link']) ?></p>

        <?php ActiveForm::end() ?>
    </div>
</main>
