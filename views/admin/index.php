<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Админ-панель — ЭкоХод';
?>
<main class="main container admin">
    <h1 class="heading-lg">Админ-панель</h1>
    <div class="admin-menu">
        <?php foreach ([
            'rental' => 'Бронирования', 'bike' => 'Велосипеды', 'user' => 'Пользователи', 'role' => 'Роли',
            'bike-type' => 'Типы велосипедов', 'bike-status' => 'Статусы велосипедов', 'rental-status' => 'Статусы бронирований',
        ] as $id => $label): ?>
            <?= Html::a($label, ["/$id/index"], ['class' => 'card admin-link title']) ?>
        <?php endforeach ?>
    </div>
</main>
