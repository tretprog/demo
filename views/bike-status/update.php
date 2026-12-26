<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeStatus $model */

$this->title = 'Изменить: ' . $model->status;
$this->params['breadcrumbs'][] = ['label' => 'Статусы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Изменение';
?>
<div class="bike-status-update">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
