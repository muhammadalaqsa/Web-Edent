<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentService
{
    public function create(Order $order, string $method): Payment
    {
        $payment = $order->payments()->create([
            'method'    => $method,
            'amount'    => $order->price,
            'reference' => $order->code . '-' . Str::upper(Str::random(6)),
        ]);

        $url = match (true) {
            config('payment.driver') !== 'live' => route('payments.fake', $payment),
            $method === 'gopay'                 => $this->midtransGopay($payment, $order),
            default                             => $this->xenditDana($payment, $order),
        };

        $payment->update(['payment_url' => $url]);

        return $payment;
    }

    /** GoPay lewat Midtrans Snap. */
    private function midtransGopay(Payment $payment, Order $order): string
    {
        $base = config('payment.midtrans.production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';

        $res = Http::withBasicAuth((string) config('payment.midtrans.server_key'), '')
            ->acceptJson()
            ->post("$base/snap/v1/transactions", [
                'transaction_details' => ['order_id' => $payment->reference, 'gross_amount' => (int) $payment->amount],
                'enabled_payments'    => ['gopay'],
                'customer_details'    => ['first_name' => $order->client->name, 'email' => $order->client->email],
                'callbacks'           => ['finish' => route('payments.finish', $payment)],
            ])->throw()->json();

        return $res['redirect_url'];
    }

    /** DANA lewat Xendit e-wallet charge. */
    private function xenditDana(Payment $payment, Order $order): string
    {
        $res = Http::withBasicAuth((string) config('payment.xendit.secret_key'), '')
            ->acceptJson()
            ->post('https://api.xendit.co/ewallets/charges', [
                'reference_id'    => $payment->reference,
                'currency'        => 'IDR',
                'amount'          => (int) $payment->amount,
                'checkout_method' => 'ONE_TIME_PAYMENT',
                'channel_code'    => 'ID_DANA',
                'channel_properties' => [
                    'success_redirect_url' => route('payments.finish', $payment),
                    'failure_redirect_url' => route('payments.finish', $payment),
                ],
            ])->throw()->json();

        return $res['actions']['desktop_web_checkout_url']
            ?? $res['actions']['mobile_web_checkout_url']
            ?? route('payments.finish', $payment);
    }
}
