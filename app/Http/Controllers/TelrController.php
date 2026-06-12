<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TelrPaymentService;

class TelrController extends Controller
{
    protected $telr;

    public function __construct(TelrPaymentService $telr)
    {
        $this->telr = $telr;
    }

    /**
     * Initiate payment request to Telr
     */
    // public function pay(Request $request)
    // {
    //     $payment = $this->telr->createPayment([
    //         'cart_id' => uniqid('cart_'), // or use order ID
    //         'amount' => 10.50,
    //         'currency' => 'SAR',
    //         'description' => 'Order Payment',
    //         'return_urls' => [
    //             'authorised' => route('telr.success'),
    //             'declined' => route('telr.declined'),
    //             'cancelled' => route('telr.cancelled'),
    //         ],
    //     ]);

    //     if ($payment['success']) {
    //         return redirect($payment['url']);
    //     }

    //     return back()->withErrors(['error' => 'Payment initiation failed', 'details' => $payment['error']]);
    // }

    /**
     * Handle successful payment
     */
    public function success(Request $request)
    {

        $ref = $request->query('ref');


        dd($ref);

    //     $telrData = [
    //     'query_params' => $request->query(),
    //     'all_params' => $request->all(),
    //     'headers' => $request->headers->all(),
    //     'url' => $request->fullUrl(),
    //     'method' => $request->method(),


    // ];
       $cartId = $request->input('cart_id');
        $tranRef = $request->input('tran_ref');
        $status = $request->input('status');
        $code = $request->input('code');
        $message = $request->input('message');
        $amount = $request->input('amount');
        $cardLast4 = $request->input('card_last4');
        $cardCode = $request->input('card_code');

        // Additional parameters that might be sent
        $tranType = $request->input('tran_type');
        $currencyCode = $request->input('currency');
        $authCode = $request->input('auth_code');

    dd($cartId, $tranRef, $status, $code, $message, $amount, $cardLast4, $cardCode, $tranType, $currencyCode, $authCode);
      return view('telr.success', [
                        'message' => 'Payment was successful!',
                        'request' => $request->all(),
                    ]);

    }

    //                 // You can verify the payment using Telr API if needed here
    //                 return view('telr.success', [
    //                     'message' => 'Payment was successful!',
    //                     'request' => $request->all(),
    //                 ]);

    //  }

    // /**
    //  * Handle declined payment
    //  */
    // public function declined(Request $request)
    // {
    //     return view('telr.declined', [
    //         'message' => 'Payment was declined.',
    //         'request' => $request->all(),
    //     ]);
    // }

    // /**
    //  * Handle cancelled payment
    //  */
    // public function cancelled(Request $request)
    // {
    //     return view('telr.cancelled', [
    //         'message' => 'Payment was cancelled.',
    //         'request' => $request->all(),
    //     ]);
    // }




}
