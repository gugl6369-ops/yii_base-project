<?php

namespace app\models;

use yii\base\Model;

class RegisterForm extends Model{

    public $login;
    public $password;
    public $name;
    public $confirm_password;

    public function rules(){
        return [
            [['login', 'password', 'confirm_password'], 'required'],
            [['login', 'password', 'confirm_password'], 'string'],
            [['name'], 'string', 'max' => 255],
            [['login'], 'validateLogin'],
            [['password'], 'validatePassword'],
            [['confirm_password'], 'validateConfirmPassword'],
        ];
    }


    public function validateLogin($attribute, $params){
        if(!User::findOne(['login'=>$this->login])){
            return true;
        }
        return $this->addError($attribute, 'Такое уже есть!');
    }

    public function register()
    {
        if ($this->validate()) {
            $user = new User();
            $user->login = $this->login;
            $user->password = \Yii::$app->security->generatePasswordHash($this->password);
            $user->name = $this->name;
            $user->save();
            return true;
        }
        else {
            return false;
        }
    }
    public function validatePassword($attribute, $params){
        if (!$this->hasErrors()) {
            return true;
        }
        else {
            $this->addError($attribute, 'Что-то не так с паролем');
        }
    }

    public function validateConfirmPassword($attribute, $params){
        if($this->confirm_password === $this->password){
           return true;
        }
        else{
            $this->addError($attribute, 'Пароли не совпадают');
        }
    }





}
