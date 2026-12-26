<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = 'Добавить статус';
$this->params['breadcrumbs'][] = ['label' => 'Статусы бронирований', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-create">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
