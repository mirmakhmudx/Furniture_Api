<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserPaymentCardsRequest;
use App\Http\Requests\UpdateUserPaymentCardsRequest;
use App\Http\Resources\UserPaymentResource;
use App\Models\UserPaymentCards;
use GrahamCampbell\ResultType\Success;

class UserPaymentCardsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }
    public function index()
    {
        return $this->response(UserPaymentResource::collection(auth()->user()->paymentCards()->get()));
    }

    public function store(StoreUserPaymentCardsRequest $request)
    {
        $card = auth()->user()->paymentCards()->create(
            [
                'name' => encrypt($request->name),
                'number' => encrypt($request->number),
                'exp_date' => encrypt($request->exp_date),
                'holder_name' => encrypt($request->holder_name),
                'payment_card_type_id' => $request->payment_card_type_id,
                'last_four_number' => substr(preg_replace('/\D/', '', $request->number), -4),
            ]);
        return $this->success('card added successfully', new UserPaymentResource($card), 201);
    }
}
