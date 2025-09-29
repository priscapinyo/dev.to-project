<?php
namespace app\models;

use Yii;
use yii\base\Model;
use app\models\User;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $password; // virtual property

    public function rules()
    {
        return [
            [['username', 'email', 'password'], 'required'],
            ['email', 'email'],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Username already taken'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Email already registered'],
            ['password', 'string', 'min' => 6],
        ];
    }

    public function signup()
    {
        if (!$this->validate()) {
            var_dump($this->errors); exit; // debug validation errors if needed
        }

        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);

        if (!$user->save()) {
            var_dump($user->errors); exit; // debug DB save errors
        }

        return $user;
    }
}
