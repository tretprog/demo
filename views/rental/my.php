<?php

/** @var yii\web\View $this */
/** @var app\models\Rental[] $rentals */

use yii\helpers\Html;

$this->title = 'Мои брони — ЭкоХод';
$this->params['footerSpaced'] = true;
?>
<main class="container catalog-page">
    <div class="page-header">
        <div class="stack-xs">
            <h1 class="heading-lg">Мои брони</h1>
            <p class="text-lg">Велосипеды, которые вы забронировали</p>
        </div>
        <?= Html::a('Забронировать', ['/bike/catalog'], ['class' => 'button button-accent']) ?>
    </div>

    <?php if (!$rentals): ?>
        <p class="text-lg">У вас пока нет броней.</p>
    <?php else: ?>
        <div class="popular-grid">
            <?php foreach ($rentals as $rental): ?>
                <article class="card bike-card">
                    <div>
                        <?= Html::img($rental->bike->getImageUrl(), ['class' => 'bike-image bike-image-compact', 'alt' => $rental->bike->name]) ?>
                        <div class="card-body">
                            <h2 class="heading-sm"><?= Html::encode($rental->bike->name) ?></h2>
                            <p class="text">
                                <?= Yii::$app->formatter->asDate($rental->start_time, 'd MMMM y') ?><br>
                                с <?= date('H:i', strtotime($rental->start_time)) ?> до <?= date('H:i', strtotime($rental->end_time)) ?>
                            </p>
                        </div>
                    </div>
                    <footer class="bike-footer">
                        <span class="badge"><?= Html::encode($rental->status->status) ?></span>
                    </footer>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</main>
