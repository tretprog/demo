<?php

use app\models\BikeType;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\BikeTypeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Типы велосипедов';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-type-index">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Добавить тип', ['create'], ['class' => 'button button-accent']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-scroll'],
        'columns' => [
            'id',
            'type',
            'description',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, BikeType $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>

</div>
