<?php

use app\models\Bike;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BikeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Велосипеды';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-index">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Добавить велосипед', ['create'], ['class' => 'button button-accent']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-scroll'],
        'columns' => [
            'id',
            'name',
            [
                'attribute' => 'type_id',
                'value' => 'type.type',
                'filter' => ArrayHelper::map(\app\models\BikeType::find()->all(), 'id', 'type'),
            ],
            [
                'attribute' => 'status_id',
                'value' => 'status.status',
                'filter' => ArrayHelper::map(\app\models\BikeStatus::find()->all(), 'id', 'status'),
            ],
            'image',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Bike $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>

</div>
