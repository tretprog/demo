<?php

use app\models\Role;
use yii\helpers\ArrayHelper;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\RoleSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Роли';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="role-index">

    <h1 class="heading-lg"><?= Html::encode($this->title) ?></h1>

    <p><?= Html::a('Добавить роль', ['create'], ['class' => 'button button-accent']) ?></p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-scroll'],
        'columns' => [
            'id',
            'name',
            [
                'class' => ActionColumn::class,
                'urlCreator' => function ($action, Role $model) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                },
            ],
        ],
    ]) ?>

</div>
