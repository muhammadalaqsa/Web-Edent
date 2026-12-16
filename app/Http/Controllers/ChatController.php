<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

/** Chat per pesanan antara client dan editor (polling). */
class ChatController extends Controller
{
    public function index(Request $request, Order $order)
    {
        $this->authorizeParticipant($request, $order);

        return $order->messages()
            ->where('id', '>', (int) $request->query('after', 0))
            ->orderBy('id')
            ->get(['id', 'sender_id', 'body', 'created_at']);
    }

    public function store(Request $request, Order $order)
    {
        $this->authorizeParticipant($request, $order);
        $data = $request->validate(['body' => 'required|string|max:2000']);

        $message = $order->messages()->create(['sender_id' => $request->user()->id, 'body' => $data['body']]);

        return response()->json($message, 201);
    }

    private function authorizeParticipant(Request $request, Order $order): void
    {
        $id = $request->user()->id;
        abort_unless($order->client_id === $id || $order->editor_id === $id, 403);
    }
}
