<?php

/**
 * Поля форм в стиле макета: подпись, значок слева, поле, текст ошибки.
 */
return function ($icon = null, $toggle = false) {
    $input = '{input}';
    if ($icon !== null) {
        $input = '<span class="material-symbols-outlined icon-sm control-icon" aria-hidden="true">' . $icon . '</span>{input}';
    }
    if ($toggle) {
        $input .= '<button type="button" class="password-toggle" aria-label="Показать пароль">'
            . '<span class="material-symbols-outlined icon-sm" aria-hidden="true">visibility</span></button>';
    }
    $class = 'input' . ($icon !== null ? ' input-with-icon' : '') . ($toggle ? ' input-with-button' : '');

    return [
        'options' => ['class' => 'field'],
        'template' => "{label}\n<div class=\"control\">$input</div>\n{error}",
        'labelOptions' => ['class' => 'label'],
        'inputOptions' => ['class' => $class],
        'errorOptions' => ['tag' => 'p', 'class' => 'error-message'],
    ];
};
