<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */

$this->title = 'Изменить: ' . 'Бронь №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Бронирования', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Изменение';
?>
<div class="rental-update">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
