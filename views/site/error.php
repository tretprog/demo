<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */

use yii\helpers\Html;

$this->title = $name;
?>
<main class="centered">
    <div class="panel">
        <h1 class="heading-md"><?= Html::encode($name) ?></h1>
        <p class="text-lg"><?= nl2br(Html::encode($message)) ?></p>
        <?= Html::a('На главную', ['/site/index'], ['class' => 'button button-accent']) ?>
    </div>
</main>
