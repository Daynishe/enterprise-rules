<?php

namespace app\models;

use yii\db\ActiveRecord;

class Category extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%categories}}';
    }

    public function rules()
    {
        return [
            [['name'], 'required', 'message' => 'Введите название категории'],
            [['name'], 'string', 'max' => 150],
            ['name', 'unique', 'message' => 'Такая категория уже существует'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название категории',
        ];
    }

    public function getRules()
    {
        return $this->hasMany(Rule::class, ['category_id' => 'id']);
    }
}
