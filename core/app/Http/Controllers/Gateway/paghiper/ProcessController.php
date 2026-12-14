<?php

namespace App\Http\Controllers\Gateway\paghiper;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaymentController;
use App\Models\Deposit;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProcessController extends Controller
{

    public static function process($request, $gateway, $amount, $deposit)
    {
        
        \PagHipperSDK\Auth::init(
            $gateway->gateway_parameters->paghiper_key,
            $gateway->gateway_parameters->token
        );

        $pagHiper = new \PagHipperSDK\PagHiper();
        $items = [];
        $items[] = (new \PagHipperSDK\Entities\Item())
            ->setItemId($deposit->id)
            ->setDescription('Plan Purchase')
            ->setQuantity(1)
            ->setPriceCents($amount);

        $payer = (new \PagHipperSDK\Entities\Payer())
            ->setPayerEmail(auth()->user()->email)
            ->setPayerName(auth()->user()->username)
            ->setPayerCpfCnpj($request->cpf);
            

        $transaction = (new \PagHipperSDK\Entities\Transaction())
            ->setOrderId($deposit->transaction_id)
            ->setNotificationUrl(route('user.paghiper.success'))
            ->setShippingMethods('PAC')
            ->setFixedDescription(true)
            ->setDaysDueDate('3')
            ->setPayer($payer)
            ->setItems($items);

            $transaction = $pagHiper->createTransaction($transaction);

            
        try {

           return $transaction->getBankSlip()->getUrlSlip();
            
        } catch (\PagHipperSDK\Exception\ErrorException $e) {
            return ['status' => false];
        }

    }

    public function returnSuccess(Request $request)
    {

        if(session('type') == 'deposit'){
            $deposit = Deposit::where('transaction_id', session('trx'))->first();
        }else{
            $deposit = Payment::where('transaction_id', session('trx'))->first();
        }

        if (!$deposit || $deposit->payment_status == 1 || !$request->filled('transaction_id')) {
            return redirect()->route('home');
        }

        $gateway = $deposit->gateway;

        try {
            $response = Http::asForm()->post('https://api.paghiper.com/transaction/status/', [
                'token' => $gateway->gateway_parameters->token,
                'apiKey' => $gateway->gateway_parameters->paghiper_key,
                'transaction_id' => $request->transaction_id,
                'notification_id' => $request->input('notification_id', ''),
            ]);
        } catch (\Exception $e) {
            $notify[] = ['error', 'Payment verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $data = $response->json();
        $status = $data['status']['status'] ?? '';

        if ($status !== 'completed') {
            $notify[] = ['error', 'Payment is not completed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        $paidCents = (int) ($data['status']['value_cents_paid'] ?? $data['status']['value_cents'] ?? 0);
        $expectedCents = (int) round($deposit->final_amount * 100);

        if ($paidCents < $expectedCents) {
            $notify[] = ['error', 'Payment amount verification failed'];

            return redirect()->route('user.dashboard')->withNotify($notify);
        }

        PaymentController::updateUserData($deposit, 0, $data['status']['transaction_id'] ?? $request->transaction_id);

        $notify[] = ['success', 'Plan Subscribed Successfully'];

        return redirect()->route('user.dashboard')->withNotify($notify);
    }
}
