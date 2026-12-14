<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class RuleSearch extends Model
{
    public $title;
    public $category_id;

    public function rules()
    {
        return [
            [['title'], 'safe'],
            [['category_id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'title' => 'Название правила',
            'category_id' => 'Категория',
        ];
    }

    public function search($params)
    {
        $query = Rule::find()->joinWith('category')->orderBy(['rules.created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 8],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'rules.title', $this->title]);
        $query->andFilterWhere(['rules.category_id' => $this->category_id]);

        return $dataProvider;
    }
}
