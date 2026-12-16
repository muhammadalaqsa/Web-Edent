<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /** Notifikasi Midtrans (GoPay). Daftarkan URL ini di dashboard Midtrans. */
    public function midtrans(Request $request)
    {
        $d = $request->all();
        $expected = hash('sha512', ($d['order_id'] ?? '') . ($d['status_code'] ?? '') . ($d['gross_amount'] ?? '') . config('payment.midtrans.server_key'));
        abort_unless(hash_equals($expected, (string) ($d['signature_key'] ?? '')), 403);

        $payment = Payment::where('reference', $d['order_id'] ?? '')->firstOrFail();

        match ($d['transaction_status'] ?? '') {
            'settlement', 'capture'              => $payment->markPaid(),
            'expire', 'cancel', 'deny', 'failure' => $payment->update(['status' => 'failed']),
            default                              => null,
        };

        return response()->json(['ok' => true]);
    }

    /** Callback Xendit (DANA). Daftarkan URL ini di dashboard Xendit. */
    public function xendit(Request $request)
    {
        $token = (string) config('payment.xendit.callback_token');
        abort_unless($token !== '' && hash_equals($token, (string) $request->header('x-callback-token')), 403);

        $data = $request->input('data', []);
        $payment = Payment::where('reference', $data['reference_id'] ?? '')->first();

        if ($payment) {
            $status = $data['status'] ?? '';
            if ($status === 'SUCCEEDED') {
                $payment->markPaid();
            } elseif (in_array($status, ['FAILED', 'VOIDED', 'EXPIRED'], true)) {
                $payment->update(['status' => 'failed']);
            }
        }

        return response()->json(['ok' => true]);
    }
}
