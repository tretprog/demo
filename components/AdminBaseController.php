<?php

namespace app\components;

use Yii;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Базовый контроллер разделов, доступных только администратору.
 * Гостя перенаправляет на вход, обычному пользователю отдаёт 403.
 */
class AdminBaseController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [self::adminRule()],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public static function adminRule()
    {
        return [
            'allow' => true,
            'roles' => ['@'],
            'matchCallback' => function () {
                return Yii::$app->user->identity->isAdmin();
            },
        ];
    }

    /** Удаление записи, на которую ссылаются другие таблицы, не должно ронять сайт. */
    protected function safeDelete($model)
    {
        try {
            $model->delete();
            Yii::$app->session->setFlash('success', 'Запись удалена.');
        } catch (IntegrityException $e) {
            Yii::$app->session->setFlash('error', 'Нельзя удалить: на эту запись ссылаются другие данные.');
        }
        return $this->redirect(['index']);
    }
}
