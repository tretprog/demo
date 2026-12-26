<?php

use app\models\RentalStatus;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\RentalStatusSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Статусы бронирований';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-status-index">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Добавить статус', ['create'], ['class' => 'button button-accent']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-scroll'],
        'columns' => [
            'id',
            'status',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, RentalStatus $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>

</div>
