<?php

namespace app\models;



use Yii;
use yii\data\ActiveDataProvider;

class MeetSearch extends Meet {

    public $search;

    public function rules() {
        return [
            [['search'], 'string'],
        ];
    }

    public function formName()
    {
        return '';
    }

    public function search($params) {
        $query = Meet::find()->where(['user_id' => Yii::$app->user->identity->id])->with('lud');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            $query->where('0=1');
            return $dataProvider;
        }

        if ($this->search != '') {
            $query->andFilterWhere(['like', 'name', $this->search]);
        }

        return $dataProvider;
    }

}
