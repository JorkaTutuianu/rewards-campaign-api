<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusRequest;
use App\Http\Requests\CreateTransactionRequest;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Throwable;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    use ApiResponseTrait;
    public function __construct(private TransactionService $transactionService) {}


    public function create(CreateTransactionRequest $request)
    {
        try {
            return $this->transactionService->createTransaction($request->user(), $request->all());
        } catch (Throwable $e) {

            Log::error('TransactionController->create() error: ' . $e->getMessage());

            return $this->fail('Something went wrong', 500);
        }
    }
    public function status(StatusRequest $request)
    {
        try {
            return $this->transactionService->getTransactionStatus($request->user(), $request->get('lang', 'en'));
        } catch (Throwable $e) {

            Log::error('TransactionController->status() error: ' . $e->getMessage());

            return $this->fail('Something went wrong', 500);
        }
    }
}
