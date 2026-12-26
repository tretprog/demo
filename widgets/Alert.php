<?php

namespace app\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Html;

/**
 * Выводит flash-сообщения: success и error.
 */
class Alert extends Widget
{
    public function run()
    {
        $html = '';
        foreach (['success' => 'check_circle', 'error' => 'error'] as $type => $icon) {
            foreach ((array) Yii::$app->session->getFlash($type, null, true) as $message) {
                $html .= '<div class="flash flash-' . $type . '" role="alert">'
                    . '<span class="material-symbols-outlined icon-sm" aria-hidden="true">' . $icon . '</span>'
                    . '<span>' . Html::encode($message) . '</span></div>';
            }
        }
        return $html === '' ? '' : '<div class="container flashes">' . $html . '</div>';
    }
}
