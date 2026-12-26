<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

$user = Yii::$app->user;
$route = Yii::$app->controller->route;
$adminControllers = ['admin', 'user', 'role', 'bike', 'bike-type', 'bike-status', 'rental', 'rental-status'];

$items = [
    ['Главная', ['/site/index'], $route === 'site/index'],
    ['Выбор велосипеда', ['/bike/catalog'], $route === 'bike/catalog' || $route === 'rental/create'],
];
if (!$user->isGuest) {
    if ($user->identity->isAdmin()) {
        $items[] = ['Админ-панель', ['/admin/index'],
            in_array(Yii::$app->controller->id, $adminControllers) && !in_array($route, ['bike/catalog', 'rental/create'])];
    } else {
        $items[] = ['Мои брони', ['/rental/index'], $route === 'rental/index'];
    }
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="<?= Html::encode($this->params['bodyClass'] ?? '') ?>">
<?php $this->beginBody() ?>
<div class="page">

    <header class="header">
        <div class="container header-inner">
            <a href="<?= Url::home() ?>" class="logo">
                <span class="logo-mark"><span class="material-symbols-outlined icon-md" aria-hidden="true">eco</span></span>
                <span class="logo-text heading-sm"><?= Html::encode(Yii::$app->name) ?></span>
            </a>

            <nav class="nav" id="main-nav" aria-label="Основная навигация">
                <?php foreach ($items as [$label, $url, $active]): ?>
                    <?= Html::a($label, $url, ['class' => 'nav-link', 'aria-current' => $active ? 'page' : null]) ?>
                <?php endforeach ?>
            </nav>

            <div class="header-actions">
                <?php if ($user->isGuest): ?>
                    <?= Html::a('Войти', ['/site/login'], ['class' => 'button button-secondary']) ?>
                <?php else: ?>
                    <?= Html::beginForm(['/site/logout']) ?>
                        <?= Html::submitButton('Выйти', ['class' => 'button button-secondary', 'title' => $user->identity->email]) ?>
                    <?= Html::endForm() ?>
                <?php endif ?>
                <button type="button" class="burger" aria-controls="main-nav" aria-expanded="false" aria-label="Меню">
                    <span class="material-symbols-outlined icon-lg" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>
    </header>

    <?= Alert::widget() ?>

    <?php if (!empty($this->params['breadcrumbs'])): // хлебные крошки есть только у страниц админки ?>
        <main class="main container admin">
            <?= Breadcrumbs::widget([
                'homeLink' => ['label' => 'Админ-панель', 'url' => ['/admin/index']],
                'links' => $this->params['breadcrumbs'],
            ]) ?>
            <?= $content ?>
        </main>
    <?php else: ?>
        <?= $content ?>
    <?php endif ?>

    <footer class="footer<?= empty($this->params['footerSpaced']) ? '' : ' footer-spaced' ?>">
        <div class="container footer-inner">
            <div class="stack-sm">
                <div class="footer-brand">
                    <span class="material-symbols-outlined icon-lg footer-icon" aria-hidden="true">eco</span>
                    <span class="heading-sm footer-title"><?= Html::encode(Yii::$app->name) ?></span>
                </div>
                <p class="text footer-text">Спокойная аренда электровелосипедов с заботой о природе и вашем комфорте.</p>
            </div>
        </div>
    </footer>

</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
