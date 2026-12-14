<?php

namespace App\Http\Controllers\Gateway\flutterwave;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PaymentController;
use App\Models\Deposit;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProcessController extends Controller
{
    public function returnSuccess(Request $request)
    {
        if($request['status'] != 'successful'){
            return redirect()->route('home');
        }

        if(session('type') == 'deposit'){
            $payment = Deposit::where('transaction_id', session('trx'))->first();
        }else{
            $payment = Payment::where('transaction_id', session('trx'))->first();
        }

        if (!$payment || $payment->payment_status == 1 || empty($request['transaction_id'])) {
            $notify[] = ['error', 'Invalid payment request'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $gateway = $payment->gateway;
        $secretKey = $gateway->gateway_parameters->reference_key ?? null;

        try {
            $response = Http::withToken($secretKey)
                ->get('https://api.flutterwave.com/v3/transactions/' . $request['transaction_id'] . '/verify');
        } catch (\Exception $e) {
            $notify[] = ['error', 'Payment verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $data = $response->json('data');

        if (!is_array($data) || ($data['status'] ?? '') !== 'successful') {
            $notify[] = ['error', 'Payment verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $expectedCurrency = strtoupper((string) $gateway->gateway_parameters->gateway_currency);
        $paidAmount = round((float) ($data['amount'] ?? 0), 2);
        $expectedAmount = round((float) $payment->final_amount, 2);

        if ($paidAmount < $expectedAmount || strtoupper((string) ($data['currency'] ?? '')) !== $expectedCurrency) {
            $notify[] = ['error', 'Payment amount verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        PaymentController::updateUserData($payment, $payment->charge, $data['id'] ?? $request['transaction_id']);

        session()->forget('trx');

        $notify[] = ['success','Successfully Purchased Plan'];

        return redirect()->route('user.dashboard')->withNotify($notify);
    }
}
