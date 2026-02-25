<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Models\User;

class TransactionController extends Controller
{
    public function setTransaction(TransactionRequest $request)
    {
        $request->validated();
        $userId = $request->input('user_id');
        $money_change = $request->input('money_change');
        $transactionNumber = \random_int(100000, 999999);
        while (Transaction::where('transaction_number', $transactionNumber)->exists()) {
            $transactionNumber = \random_int(100000, 999999);
        }

        $user = User::find($userId);

        if ($user) {
            $user->money = $user->money + $money_change;
            if ($user->money < 0) {
                return response()->json([
                    'status' => 'false',
                    'message' => 'insufficient funds',
                    'transaction_number' => $transactionNumber
                ], 422);
            }
            $userTransactions = $user->getTransactions();
            $userTransactions[] = $transactionNumber;
            $user->transaction_numbers = $userTransactions;
            $user->save();

            $newTransaction = new Transaction($request->validated());
            $newTransaction->transaction_number = $transactionNumber;
            $newTransaction->save();

            return response()->json([
                'status' => 'success',
                'message' => 'transaction complite',
                'transaction_number' => $transactionNumber,
            ], 201);
        } else {
            return response()->json([
                'statis' => 'false',
                'message' => 'user don`t found',
                'user_id' => $userId,
                'transaction_number' => $transactionNumber,
            ], 404);
        }
    }
}
