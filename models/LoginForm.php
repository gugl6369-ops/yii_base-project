<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model{

    public $login;
    public $password;
    private User|null $_user = null;
    private bool $_userLoaded = false;

    public function rules(){
        return [
            [['login', 'password'], 'required'],
            [['password'], 'validatePassword'],
        ];
    }

    public function validatePassword(string $attribute, array|null $params): void
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !Yii::$app->security->validatePassword($this->password, $user->password)) {
                $this->addError($attribute, 'Не нравится мне пароль и логин');
            }
        }
    }

    public function getUser(): User|null
    {
        if (!$this->_userLoaded) {
            $this->_user = User::findOne(['login' => $this->login]);
            $this->_userLoaded = true;
        }

        return $this->_user;
    }

    public function login(): bool
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser());
        }
        return false;
    }





}
