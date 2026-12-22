<?php

namespace app\controllers;

use app\models\LoginForm;
use app\models\RegisterForm;
use app\models\User;
use Yii;
use yii\web\Controller;
use yii\web\Request;

class AuthController extends Controller
{
    public function actionLogin(Request $request) {
        if (!Yii::$app->user->isGuest){
            return $this->goHome();
        }

        $model = new LoginForm();

        if ($model->load($request->post()) && $model->login()){
            return $this->goBack();
        }

        return $this->render('login', ['model' => $model]);
    }

    public function actionRegister(Request $request) {
        if (!Yii::$app->user->isGuest){
            return $this->goHome();
        }

        $model = new RegisterForm();
        if ($model->load($request->post()) && $model->register()) {
            $user = User::findOne(['login' => $model->login]);
            Yii::$app->user->login($user);
            return $this->goBack();
        }

        return $this->render('register', ['model' => $model]);
    }
    public function actionLogout() {
        Yii::$app->user->logout();
        return $this->goHome();
    }

}
