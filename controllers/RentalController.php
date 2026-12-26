<?php

namespace app\controllers;

use Yii;
use app\components\AdminBaseController;
use app\models\Bike;
use app\models\BookingForm;
use app\models\Rental;
use app\models\RentalSearch;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

/**
 * Бронирования: пользователь видит свои и создаёт новые, администратор управляет всеми.
 */
class RentalController extends AdminBaseController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        array_unshift($behaviors['access']['rules'], ['actions' => ['index', 'create'], 'allow' => true, 'roles' => ['@']]);
        return $behaviors;
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->identity->isAdmin()) {
            return $this->render('my', [
                'rentals' => Rental::find()
                    ->with(['bike', 'status'])
                    ->where(['user_id' => Yii::$app->user->id])
                    ->orderBy(['start_time' => SORT_DESC])
                    ->all(),
            ]);
        }

        $searchModel = new RentalSearch();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search($this->request->queryParams),
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate($bike_id = null)
    {
        $isAdmin = Yii::$app->user->identity->isAdmin();
        $model = new BookingForm([
            'bike_id' => $bike_id,
            'user_id' => Yii::$app->user->id,
            'date' => date('Y-m-d', strtotime('+1 day')),
        ]);

        if ($model->load($this->request->post())) {
            if (!$isAdmin) {
                $model->user_id = Yii::$app->user->id; // нельзя забронировать на чужое имя
            }
            if ($model->book()) {
                Yii::$app->session->setFlash('success', 'Бронь оформлена.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::findAvailable()->orderBy('id')->all(), 'id', 'name'),
            'users' => $isAdmin ? ArrayHelper::map(User::find()->orderBy('email')->all(), 'id', 'email') : [],
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        return $this->safeDelete($this->findModel($id));
    }

    protected function findModel($id)
    {
        if (($model = Rental::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Страница не найдена.');
    }
}
