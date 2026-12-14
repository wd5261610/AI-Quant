<?php

namespace App\Http\Controllers\Gateway\paystack;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProcessController extends Controller{
    public function returnSuccess(Request $request)
    {
        // 当前配置仅保存了前端 Public Key，无法在服务端校验 Paystack 交易，
        // 为避免伪造 reference 直接入账，回调暂不处理；接入 Secret Key 校验后可恢复。
        $notify[] = ['error', 'This payment gateway is temporarily unavailable. Please contact support.'];

        return redirect()->route('user.dashboard')->withNotify($notify);
    }
}
