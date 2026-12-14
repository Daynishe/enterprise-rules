<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return '{{%users}}';
    }

    public function rules()
    {
        return [
            [['name', 'email', 'password', 'role'], 'required', 'message' => 'Заполните это поле'],
            [['name', 'email'], 'string', 'max' => 255],
            ['email', 'email', 'message' => 'Введите корректный адрес электронной почты'],
            ['email', 'unique', 'message' => 'Пользователь с таким адресом уже существует'],
            ['role', 'in', 'range' => ['employee', 'admin']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'role' => 'Роль',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }
}
