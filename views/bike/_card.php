<?php

/** @var yii\web\View $this */
/** @var app\models\Bike $bike */
/** @var bool $compact */

use app\models\Bike;
use yii\helpers\Html;

$available = (int) $bike->status_id === Bike::STATUS_AVAILABLE;
?>
<article class="card bike-card">
    <div>
        <?= Html::img($bike->getImageUrl(), [
            'class' => 'bike-image' . ($compact ? ' bike-image-compact' : ''),
            'alt' => 'Электровелосипед ' . $bike->name,
        ]) ?>
        <div class="card-body">
            <h3 class="heading-sm"><?= Html::encode($bike->name) ?></h3>
            <p class="text"><?= Html::encode($bike->type->description ?? '') ?></p>
        </div>
    </div>
    <footer class="bike-footer">
        <?php if ($available): ?>
            <?= Html::a('Забронировать', ['/rental/create', 'bike_id' => $bike->id], ['class' => 'button button-accent']) ?>
        <?php else: ?>
            <span class="text"><?= Html::encode($bike->status->status ?? 'Недоступен') ?></span>
        <?php endif ?>
    </footer>
</article>
