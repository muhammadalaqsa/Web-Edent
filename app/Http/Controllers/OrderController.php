<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /** History pesanan, sesuai role. */
    public function index(Request $request)
    {
        $u = $request->user();
        $orders = Order::with(['client', 'editor', 'service', 'payments'])
            ->when($u->isClient(), fn ($q) => $q->where('client_id', $u->id))
            ->when($u->isEditor(), fn ($q) => $q->where('editor_id', $u->id))
            ->latest()->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create(Service $service)
    {
        abort_unless($service->is_active, 404);
        return view('orders.create', ['service' => $service->load('editor')]);
    }

    public function store(Request $request, Service $service)
    {
        abort_unless($service->is_active, 404);
        $data = $request->validate(['brief' => 'required|string|min:10|max:3000']);

        $order = Order::create([
            'code'      => 'ORD-' . Str::upper(Str::random(8)),
            'client_id' => $request->user()->id,
            'editor_id' => $service->editor_id,
            'service_id'=> $service->id,
            'price'     => $service->price,
            'brief'     => $data['brief'],
        ]);

        return redirect()->route('orders.show', $order)->with('ok', 'Pesanan dibuat. Silakan lakukan pembayaran.');
    }

    public function show(Request $request, Order $order)
    {
        $this->authorizeView($request, $order);
        $order->load(['client', 'editor', 'service', 'payments']);

        return view('orders.show', compact('order'));
    }

    // ----- aksi editor -----
    public function accept(Request $request, Order $order)
    {
        abort_unless($order->editor_id === $request->user()->id && $order->status === 'paid', 403);
        $order->update(['status' => 'in_progress']);
        return back()->with('ok', 'Pesanan diterima dan mulai dikerjakan.');
    }

    public function deliver(Request $request, Order $order)
    {
        abort_unless($order->editor_id === $request->user()->id && $order->status === 'in_progress', 403);
        $data = $request->validate(['delivery_url' => 'required|url|max:500']);
        $order->update(['status' => 'delivered', 'delivery_url' => $data['delivery_url']]);
        return back()->with('ok', 'Hasil edit dikirim ke client.');
    }

    // ----- aksi client -----
    public function complete(Request $request, Order $order)
    {
        abort_unless($order->client_id === $request->user()->id && $order->status === 'delivered', 403);
        $order->update(['status' => 'completed']);
        return back()->with('ok', 'Pesanan selesai. Terima kasih!');
    }

    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->client_id === $request->user()->id && $order->status === 'pending_payment', 403);
        $order->update(['status' => 'cancelled']);
        return back()->with('ok', 'Pesanan dibatalkan.');
    }

    private function authorizeView(Request $request, Order $order): void
    {
        $u = $request->user();
        abort_unless($u->isAdmin() || $order->client_id === $u->id || $order->editor_id === $u->id, 403);
    }
}
