<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BikeType $model */

$this->title = 'Изменить: ' . $model->type;
$this->params['breadcrumbs'][] = ['label' => 'Типы велосипедов', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Изменение';
?>
<div class="bike-type-update">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
