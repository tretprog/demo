<?php

/** @var yii\web\View $this */
/** @var app\models\Bike[] $bikes */

$this->title = 'Выбор велосипеда — ЭкоХод';
$this->params['footerSpaced'] = true;
?>
<main class="container catalog-page">
    <div class="page-header">
        <div class="stack-xs">
            <h1 class="heading-lg">Выбор электровелосипеда</h1>
            <p class="text-lg">Укажите удобное время и выберите модель — мы подготовим её к вашему приходу</p>
        </div>
    </div>

    <?php if (!$bikes): ?>
        <p class="text-lg">Пока нет ни одного велосипеда.</p>
    <?php else: ?>
        <div class="catalog-grid">
            <?php foreach ($bikes as $bike): ?>
                <?= $this->render('_card', ['bike' => $bike, 'compact' => true]) ?>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</main>
