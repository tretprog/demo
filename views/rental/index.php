<?php

use app\models\Rental;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Бронирования';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rental-index">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Новая бронь', ['create'], ['class' => 'button button-accent']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-scroll'],
        'columns' => [
            'id',
            [
                'attribute' => 'user_id',
                'value' => 'user.email',
                'filter' => ArrayHelper::map(\app\models\User::find()->all(), 'id', 'email'),
            ],
            [
                'attribute' => 'bike_id',
                'value' => 'bike.name',
                'filter' => ArrayHelper::map(\app\models\Bike::find()->all(), 'id', 'name'),
            ],
            'start_time',
            'end_time',
            [
                'attribute' => 'status_id',
                'value' => 'status.status',
                'filter' => ArrayHelper::map(\app\models\RentalStatus::find()->all(), 'id', 'status'),
            ],
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Rental $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>

</div>
