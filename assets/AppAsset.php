<?php

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Стили и скрипты сайта. Bootstrap не подключается: дизайн из cite самодостаточен.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'https://fonts.googleapis.com/css2?family=Sofia+Sans+Semi+Condensed:wght@600;700&family=Montserrat:wght@400;500;600&display=swap',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block',
        'css/style.css',
        'css/app.css',
    ];
    public $js = [
        'js/app.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}
