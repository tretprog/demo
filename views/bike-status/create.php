<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeStatus $model */

$this->title = 'Добавить статус';
$this->params['breadcrumbs'][] = ['label' => 'Статусы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-status-create">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
