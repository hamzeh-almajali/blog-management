<?php

namespace app\models;

use yii\base\Model;
use Yii;

class SignupForm extends Model
{
    public $username;
    public $password;
    public $confirm_password;

    public function rules()
    {
           return [
            [['username', 'password', 'confirm_password'], 'required'],
            [['username'], 'string', 'min' => 3, 'max' => 50],
            ['username', 'unique', 'targetClass' => \app\models\User::class, 'message' => 'This username has already been taken.'],
            [['password'], 'string', 'min' => 6],
            ['confirm_password', 'compare', 'compareAttribute' => 'password', 'message' => "Passwords don't match"],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->role = 'editor'; 
        return $user->save() ? $user : null;
    }
}
