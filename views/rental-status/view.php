<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\RentalStatus $model */

$this->title = $model->status;
$this->params['breadcrumbs'][] = ['label' => 'Статусы бронирований', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-view">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'button button-accent']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'button button-secondary',
            'data' => ['confirm' => 'Удалить эту запись?', 'method' => 'post'],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'status',
        ],
    ]) ?>

</div>
