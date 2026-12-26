<?php

/** @var yii\web\View $this */
/** @var app\models\Bike[] $bikes */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'ЭкоХод — Аренда электровелосипедов для спокойных прогулок';
$hero = Url::to('@web/images/hero.jpg');
?>
<main class="main">

    <section class="container hero">
        <div class="hero-grid">
            <div class="hero-column stack-lg">
                <h1 class="heading-xl">Лёгкие велопрогулки на свежем воздухе</h1>
                <p class="text-lg hero-text text-pretty">Арендуйте комфортный электровелосипед на удобное время без залога и лишней суеты. Бесшумный мотор помогает на подъёмах, чтобы вы просто наслаждались природой и движением.</p>
                <div class="hero-actions">
                    <a href="<?= Url::to(['/bike/catalog']) ?>" class="button button-accent button-large button-focus pulse-button">
                        <span class="material-symbols-outlined icon-sm" aria-hidden="true">electric_bike</span>
                        Выбрать велосипед
                    </a>
                </div>
            </div>
            <div class="hero-column">
                <div class="hero-image-frame">
                    <img class="hero-image" src="<?= $hero ?>" alt="Двое улыбающихся людей на зелёных электровелосипедах в солнечном парке">
                </div>
            </div>
        </div>
    </section>

    <section class="benefits">
        <div class="container">
            <div class="benefits-grid">
                <?php foreach ([
                    ['volume_off', '', 'Тишина и чистый воздух', 'Наши электровелосипеды работают бесшумно и без выхлопов — вы слышите только пение птиц и шелест листвы.'],
                    ['schedule', ' benefit-icon-tertiary', 'Бронь на точное время', 'Велосипед со 100% зарядом будет ждать вас к выбранному часу. Бесплатная отмена за 2 часа до начала.'],
                    ['volunteer_activism', '', 'Комфорт без подготовки', 'Мягкая посадка, плавный старт и 3 уровня поддержки педалей — прогулка приносит радость, а не усталость.'],
                ] as [$icon, $modifier, $title, $text]): ?>
                    <article class="card benefit">
                        <span class="benefit-icon<?= $modifier ?>"><span class="material-symbols-outlined icon-md" aria-hidden="true"><?= $icon ?></span></span>
                        <h2 class="heading-sm"><?= $title ?></h2>
                        <p class="text text-pretty"><?= $text ?></p>
                    </article>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <?php if ($bikes): ?>
        <section class="container popular">
            <div class="section-header">
                <div class="stack-xs">
                    <h2 class="heading-lg">Популярные электровелосипеды</h2>
                    <p class="text-lg">Подберём модель под ваш темп и длительность прогулки</p>
                </div>
            </div>
            <div class="popular-grid">
                <?php foreach ($bikes as $bike): ?>
                    <?= $this->render('//bike/_card', ['bike' => $bike, 'compact' => false]) ?>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>

    <section class="steps" id="how-it-works">
        <div class="container steps-grid">
            <div class="steps-column">
                <?= Html::img('https://lh3.googleusercontent.com/aida/ALJJyrAsqQNoUKSISTPwAEwVItNUYGaMbBvGmTHQohpwrMhTUq2mnUMddbZ8uPdHcKvB53eooNaH2Z6roEhCjApFGPoENjrTPVpz9CHKu4oGsViGWlrDwoUNaL2bJzu0dTdwJZccxmx1Xq9Zu_AVjc3gbUt1c6gOU4ZQk_mXSYVL7SLfASvLjUq66TyZ4OGo0qXjgp0ioghmHDjcyfJ2-SoEcpgwqxmHU_Q5vEpw_mdOsbj5Ve9IlgW8pSucC8hGtBM0xg', [
                    'class' => 'steps-image',
                    'alt' => 'Пара улыбается во время утренней велопрогулки в зелёном парке',
                    'onerror' => "this.onerror=null;this.src='" . $hero . "'",
                ]) ?>
            </div>
            <div class="steps-column stack-lg">
                <h2 class="heading-lg">Три простых шага до выезда</h2>
                <div class="stack-md">
                    <?php foreach ([
                        ['Выберите время и модель', 'Укажите дату, удобный час и подходящий электровелосипед на сайте.'],
                        ['Заберите без очередей', 'Покажите код бронирования в пункте выдачи — велосипед уже заряжен и отрегулирован под ваш рост.'],
                        ['Отдыхайте в своём ритме', 'Возвращайте велосипед к выбранному времени или продлите прогулку прямо из личного кабинета.'],
                    ] as $i => [$title, $text]): ?>
                        <div class="card step">
                            <span class="step-number"><?= $i + 1 ?></span>
                            <div>
                                <h3 class="title"><?= $title ?></h3>
                                <p class="text"><?= $text ?></p>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </section>

</main>
