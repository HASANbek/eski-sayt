<?php

namespace frontend\controllers;

use uzdevid\payme\merchant\savings\SavingsAccount;
use uzdevid\payme\merchant\savings\SavingsControllerInterface;
use common\models\User;
use common\models\PaymeTransaction;
use common\models\Transaction;
use common\models\service\TransactionService;

class PaymeController extends SavingsAccount implements SavingsControllerInterface {

    public $enableCsrfValidation = false;

    public function init(): void {
        $this->key = "1dQrNEJzpPqntSC%&bP#Gsdc5u4YF1RtzT0h";
        parent::init();
    }

    public function userClass(): string {
        return User::class;
    }

    function transactionClass(): string {
        return PaymeTransaction::class;
    }

    function checkAmount(int $amount): bool {
        return $amount >= 1 && $amount <= 999999999;
    }

    function allowTransaction(array $payload): bool {
        return true;
    }

    function transactionPerformed($transaction): void {
        /** @var PaymeTransaction $transaction */

        $model = new Transaction();
        $model->source = TransactionService::SOURCE_PAYME; // payme
        $model->source_id = $transaction->id;
        $model->user_id = 1;
        $model->amount = $transaction->amount;
        $model->type = TransactionService::TYPE_TOP_UP; // top-up
        $model->create_time = time() * 1000;
        $model->save();
    }

    function allowRefund($transaction): bool {
        /** @var PaymeTransaction $transaction */
        return true;
    }

    function userBalance(int $userId): int {
        // transaction jadvalidan foydalanuvchi balansini hisoblash,
        // misol sifatida ushbu TransactionService klassi beriladi.
        return TransactionService::userBalance($userId) * 100;
    }

    function refund($transaction): void {
        /** @var PaymeTransaction $transaction */

        $model = new Transaction();
        $model->user_id = 1;
        $model->amount = $transaction->amount;
        $model->type = TransactionService::TYPE_REFUND; // refund
        $model->create_time = time() * 1000;
        $model->save();
    }
}