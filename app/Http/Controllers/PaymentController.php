<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Request $request, Order $order)
    {
        $this->ownPending($request, $order);
        return view('payments.create', compact('order'));
    }

    public function store(Request $request, Order $order, PaymentService $payments)
    {
        $this->ownPending($request, $order);
        $data = $request->validate(['method' => 'required|in:dana,gopay']);

        $payment = $payments->create($order, $data['method']);

        return redirect()->away($payment->payment_url);
    }

    /** Halaman simulasi (hanya jika PAYMENT_DRIVER=fake). */
    public function fake(Request $request, Payment $payment)
    {
        $this->guardFake($request, $payment);
        return view('payments.fake', compact('payment'));
    }

    public function fakePay(Request $request, Payment $payment)
    {
        $this->guardFake($request, $payment);
        $payment->markPaid();
        return redirect()->route('payments.finish', $payment);
    }

    public function finish(Request $request, Payment $payment)
    {
        abort_unless($payment->order->client_id === $request->user()->id, 403);

        return redirect()->route('orders.show', $payment->order)->with('ok',
            $payment->status === 'paid' ? 'Pembayaran berhasil.' : 'Pembayaran sedang diproses. Status akan diperbarui otomatis.');
    }

    private function ownPending(Request $request, Order $order): void
    {
        abort_unless($order->client_id === $request->user()->id && $order->status === 'pending_payment', 403);
    }

    private function guardFake(Request $request, Payment $payment): void
    {
        abort_unless(config('payment.driver') === 'fake', 404);
        abort_unless($payment->order->client_id === $request->user()->id, 403);
    }
}
