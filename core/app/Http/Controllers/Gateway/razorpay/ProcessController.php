<?php

namespace App\Http\Controllers\Gateway\razorpay;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PaymentController;
use App\Models\Deposit;
use App\Models\Payment;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class ProcessController extends Controller
{
    public function returnSuccess(Request $request)
    {
        $requestData = $request->all();

        if(session('type') == 'deposit'){
            $deposit = Deposit::where('transaction_id', session('trx'))->first();
        }else{
            $deposit = Payment::where('transaction_id', session('trx'))->first();
        }

        if (!$deposit || empty($requestData['razorpay_payment_id'])) {
            $notify [] = ['error','Invalid payment request'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        if ($deposit->payment_status == 1) {
            $notify [] = ['success','Payment already completed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $gateway = $deposit->gateway;

        try {
            $api = new Api($gateway->gateway_parameters->razor_key, $gateway->gateway_parameters->razor_secret);

            $payment = $api->payment->fetch($requestData['razorpay_payment_id']);
        } catch (\Exception $e) {
            $notify [] = ['error','Payment verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $expectedAmount = (int) round($deposit->final_amount * 100);

        if ( ($payment->status ?? '') !== 'captured' || (int) $payment->amount !== $expectedAmount ) {
            $notify [] = ['error','Payment amount or status verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        PaymentController::updateUserData($deposit, 0, $payment->id);

        session()->forget('trx');

        $notify [] = ['success','Payment completed successfully'];

        return redirect()->route('user.dashboard')->withNotify($notify);
    }
}
