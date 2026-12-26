<?php

namespace app\controllers;

use app\components\AdminBaseController;

/**
 * Админ-панель.
 */
class AdminController extends AdminBaseController
{
    public function actionIndex()
    {
        return $this->render('index');
    }
}
