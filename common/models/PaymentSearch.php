<?php

namespace common\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Payment;

/**
 * PaymentSearch represents the model behind the search form of `common\models\Payment`.
 */
class PaymentSearch extends Payment
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'init_time', 'riskLevel', 'updated', 'created'], 'integer'],
            [['uuid', 'octo_uuid', 'auto_capture', 'user_name', 'user_phone', 'user_email', 'currency', 'description', 'return_url', 'notify_url', 'language', 'status', 'octo_pay_url', 'errorMessage', 'apiMessageForDevelopers', 'signature', 'hash_key', 'card_country', 'maskedPan', 'rrn', 'payed_time', 'card_type', 'is_physical_card'], 'safe'],
            [['total_sum', 'refunded_sum', 'transfer_sum'], 'number'],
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
        $query = Payment::find()->orderBy(['id' => SORT_DESC]);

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
            'init_time' => $this->init_time,
            'total_sum' => $this->total_sum,
            'refunded_sum' => $this->refunded_sum,
            'transfer_sum' => $this->transfer_sum,
            'riskLevel' => $this->riskLevel,
            'updated' => $this->updated,
            'created' => $this->created,
        ]);

        $query->andFilterWhere(['like', 'uuid', $this->uuid])
            ->andFilterWhere(['like', 'octo_uuid', $this->octo_uuid])
            ->andFilterWhere(['like', 'auto_capture', $this->auto_capture])
            ->andFilterWhere(['like', 'user_name', $this->user_name])
            ->andFilterWhere(['like', 'user_phone', $this->user_phone])
            ->andFilterWhere(['like', 'user_email', $this->user_email])
            ->andFilterWhere(['like', 'currency', $this->currency])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'return_url', $this->return_url])
            ->andFilterWhere(['like', 'notify_url', $this->notify_url])
            ->andFilterWhere(['like', 'language', $this->language])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'octo_pay_url', $this->octo_pay_url])
            ->andFilterWhere(['like', 'errorMessage', $this->errorMessage])
            ->andFilterWhere(['like', 'apiMessageForDevelopers', $this->apiMessageForDevelopers])
            ->andFilterWhere(['like', 'signature', $this->signature])
            ->andFilterWhere(['like', 'hash_key', $this->hash_key])
            ->andFilterWhere(['like', 'card_country', $this->card_country])
            ->andFilterWhere(['like', 'maskedPan', $this->maskedPan])
            ->andFilterWhere(['like', 'rrn', $this->rrn])
            ->andFilterWhere(['like', 'payed_time', $this->payed_time])
            ->andFilterWhere(['like', 'card_type', $this->card_type])
            ->andFilterWhere(['like', 'is_physical_card', $this->is_physical_card]);

        return $dataProvider;
    }
}
