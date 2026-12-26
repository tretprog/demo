<?php

/** @var yii\web\View $this */
/** @var app\models\BookingForm $model */
/** @var array $bikes */
/** @var array $users пустой для обычного пользователя */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Бронирование — ЭкоХод';
$this->params['bodyClass'] = 'page-form';
$field = require Yii::getAlias('@app/views/common/_fields.php');

$select = function ($icon, $extra = '') use ($field) {
    $config = $field($icon);
    $config['inputOptions']['class'] .= ' select' . $extra;
    return $config;
};
$hours = function ($from, $to) {
    $list = [];
    for ($h = $from; $h <= $to; $h++) {
        $list[$h] = sprintf('%02d:00', $h);
    }
    return $list;
};
$small = ['class' => 'label-small'];
?>
<main class="centered">
    <div class="panel panel-wide">
        <div class="stack-xs">
            <h1 class="heading-md">Бронирование</h1>
            <p class="text">Выберите модель электровелосипеда и удобное время прогулки</p>
        </div>

        <?php $form = ActiveForm::begin(['id' => 'booking-form', 'options' => ['class' => 'stack-lg']]) ?>

            <?php if ($users): ?>
                <?= $form->field($model, 'user_id', $select('person'))->dropDownList($users) ?>
            <?php endif ?>

            <?= $form->field($model, 'bike_id', $select('pedal_bike'))
                ->dropDownList($bikes, ['prompt' => 'Выберите велосипед']) ?>

            <?= $form->field($model, 'date', $field('calendar_month'))
                ->input('date', ['min' => date('Y-m-d')]) ?>

            <div class="stack-xs">
                <span class="label">Время аренды</span>
                <div class="time-grid">
                    <?= $form->field($model, 'time_start', $select('schedule', ' select-time'))
                        ->label(null, $small)->dropDownList($hours(9, 20)) ?>
                    <?= $form->field($model, 'time_end', $select('event_available', ' select-time'))
                        ->label(null, $small)->dropDownList($hours(10, 21)) ?>
                </div>
            </div>

            <div class="form-actions">
                <?= Html::a('Отмена', ['/bike/catalog'], ['class' => 'link']) ?>
                <?= Html::submitButton('Забронировать', ['class' => 'button button-accent button-submit button-focus']) ?>
            </div>

        <?php ActiveForm::end() ?>
    </div>
</main>
