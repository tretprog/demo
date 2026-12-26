<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Форма входа по электронной почте и паролю.
 */
class LoginForm extends Model
{
    public $email;
    public $password;

    private $_user = false;

    public function rules()
    {
        return [
            [['email'], 'trim'],
            [['email', 'password'], 'required'],
            [['email'], 'email'],
            ['password', 'validatePassword'],
        ];
    }

    public function attributeLabels()
    {
        return ['email' => 'Электронная почта', 'password' => 'Пароль'];
    }

    public function validatePassword($attribute)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();
            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Неверная почта или пароль.');
            }
        }
    }

    public function login()
    {
        return $this->validate() && Yii::$app->user->login($this->getUser());
    }

    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByEmail($this->email);
        }
        return $this->_user;
    }
}
