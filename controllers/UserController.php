<?php

namespace app\controllers;

use Yii;
use app\models\User;
use app\models\UserSearch;
use app\components\AdminBaseController;
use yii\web\NotFoundHttpException;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends AdminBaseController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // регистрация доступна гостям
        array_unshift($behaviors['access']['rules'], ['actions' => ['create'], 'allow' => true, 'roles' => ['?']]);
        return $behaviors;
    }

    /**
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single User model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Регистрация (для гостя) или создание пользователя (для администратора).
     */
    public function actionCreate()
    {
        $isGuest = Yii::$app->user->isGuest;
        $model = new User(['scenario' => User::SCENARIO_CREATE]);

        if ($model->load($this->request->post())) {
            if ($isGuest) {
                $model->role_id = User::ROLE_USER; // гость не может выбрать себе роль
            }
            if ($model->save()) {
                if ($isGuest) {
                    Yii::$app->user->login($model);
                    Yii::$app->session->setFlash('success', 'Регистрация прошла успешно!');
                    return $this->redirect(['bike/catalog']);
                }
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $model->password = '';
        return $this->render($isGuest ? 'register' : 'create', ['model' => $model]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        return $this->safeDelete($this->findModel($id));
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
