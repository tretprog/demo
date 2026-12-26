<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */

$this->title = 'Бронь №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Бронирования', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-view">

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
            'user.email:text:Пользователь',
            'bike.name:text:Велосипед',
            'start_time',
            'end_time',
            'status.status:text:Статус',
        ],
    ]) ?>

</div>
