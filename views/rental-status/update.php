<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = 'Изменить: ' . $model->status;
$this->params['breadcrumbs'][] = ['label' => 'Статусы бронирований', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Изменение';
?>
<div class="rental-status-update">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
