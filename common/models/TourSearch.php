<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Tour;

/**
 * TourSearch represents the model behind the search form of `common\models\Tour`.
 */
class TourSearch extends Tour
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'category_id', 'view', 'position', 'created', 'updated'], 'integer'],
            [['keywords', 'description_ru', 'description_en', 'description_esp', 'title_ru', 'title_en', 'title_esp', 'duration_ru', 'duration_en', 'duration_esp', 'best_time_ru', 'best_time_en', 'best_time_esp', 'image', 'content_ru', 'content_en', 'content_esp'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Tour::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'category_id' => $this->category_id,
            'view' => $this->view,
            'position' => $this->position,
            'created' => $this->created,
            'updated' => $this->updated,
        ]);

        $query->andFilterWhere(['like', 'keywords', $this->keywords])
            ->andFilterWhere(['like', 'description_ru', $this->description_ru])
            ->andFilterWhere(['like', 'description_en', $this->description_en])
            ->andFilterWhere(['like', 'description_esp', $this->description_esp])
            ->andFilterWhere(['like', 'title_ru', $this->title_ru])
            ->andFilterWhere(['like', 'title_en', $this->title_en])
            ->andFilterWhere(['like', 'title_esp', $this->title_esp])
            ->andFilterWhere(['like', 'duration_ru', $this->duration_ru])
            ->andFilterWhere(['like', 'duration_en', $this->duration_en])
            ->andFilterWhere(['like', 'duration_esp', $this->duration_esp])
            ->andFilterWhere(['like', 'best_time_ru', $this->best_time_ru])
            ->andFilterWhere(['like', 'best_time_en', $this->best_time_en])
            ->andFilterWhere(['like', 'best_time_esp', $this->best_time_esp])
            ->andFilterWhere(['like', 'image', $this->image])
            ->andFilterWhere(['like', 'content_ru', $this->content_ru])
            ->andFilterWhere(['like', 'content_en', $this->content_en])
            ->andFilterWhere(['like', 'content_esp', $this->content_esp]);

        return $dataProvider;
    }
}
