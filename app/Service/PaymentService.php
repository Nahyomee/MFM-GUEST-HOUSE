<?php

namespace App\Service;

use Flutterwave\Payments\Data\Currency;
use Flutterwave\Payments\Facades\Flutterwave;

class PaymentService
{
    public function generateFlutterwaveReference()
    {
        return Flutterwave::generateTransactionReference();
    }

    public function initialize($payment, $reference)
    {            
        $payload = [
            "tx_ref" => $reference,
            'payment_options' => 'card,banktransfer,ussd',
            'redirect_url' => $payment['redirect_url'],
            "amount" => $payment['price'],
            "currency" => Currency::NGN,
            "customer" => [
                "email" => $payment['email'] ?? "mfm@gmail.com",
                'name' => $payment['name']
            ],
            "customizations" => [
                "title" => 'Registration',
                "description" => $payment['description']
            ]
        ];
        $payment_link = Flutterwave::render('standard', $payload);
        return $payment_link;
    }

    public function getTransactionIDFromCallback()
    {
        
        return Flutterwave::getTransactionIDFromCallback();
    }
    
    public function verifyTransaction($transactionID)
    {
        $transaction = Flutterwave::use('transactions');
        return $transaction->verifyTransactionReference($transactionID);

    }
}
