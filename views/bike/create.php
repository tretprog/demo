<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */

$this->title = 'Добавить велосипед';
$this->params['breadcrumbs'][] = ['label' => 'Велосипеды', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-create">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
