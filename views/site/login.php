<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход — ЭкоХод';
$this->params['bodyClass'] = 'page-form';
$field = require Yii::getAlias('@app/views/common/_fields.php');
?>
<main class="centered">
    <div class="panel">
        <h1 class="heading-md">Вход</h1>

        <?php $form = ActiveForm::begin(['id' => 'login-form', 'options' => ['class' => 'stack-md']]) ?>

            <?= $form->field($model, 'email', $field('mail'))
                ->input('email', ['placeholder' => 'anna@ecohod.ru', 'autofocus' => true]) ?>

            <?= $form->field($model, 'password', $field('lock', true))
                ->passwordInput(['placeholder' => '••••••••', 'autocomplete' => 'current-password']) ?>

            <?= Html::submitButton('Войти', ['class' => 'button button-accent button-block']) ?>

            <p class="form-footer"><?= Html::a('Еще не зарегистрированы?', ['/user/create'], ['class' => 'link']) ?></p>

        <?php ActiveForm::end() ?>
    </div>
</main>
