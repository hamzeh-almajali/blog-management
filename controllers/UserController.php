<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\SignupForm;

class UserController extends Controller
{
    public function actionRegister()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            return $this->redirect(['site/login']);
        }
        return $this->render('register', ['model' => $model]);
    }
} 