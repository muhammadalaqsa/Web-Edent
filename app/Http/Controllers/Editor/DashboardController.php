<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    /** Hanya data milik editor yang sedang login. */
    public function index(Request $request)
    {
        $me = $request->user()->id;

        $paid = Payment::where('status', 'paid')
            ->whereHas('order', fn ($q) => $q->where('editor_id', $me))
            ->where('paid_at', '>=', now()->subMonths(11)->startOfMonth())
            ->get();

        $monthly = $paid->groupBy(fn ($p) => $p->paid_at->format('Y-m'))
            ->map(fn ($g) => ['total' => $g->sum('amount'), 'count' => $g->count()])
            ->sortKeysDesc();

        $thisMonth = $monthly[now()->format('Y-m')]['total'] ?? 0;
        $allTime = Payment::where('status', 'paid')->whereHas('order', fn ($q) => $q->where('editor_id', $me))->sum('amount');
        $byStatus = Order::where('editor_id', $me)->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('editor.dashboard', compact('monthly', 'thisMonth', 'allTime', 'byStatus'));
    }

    public function pdf(Request $request)
{
    $user = $request->user();

    $monthly = Payment::where('status', 'paid')
        ->whereHas('order', fn ($q) => $q->where('editor_id', $user->id))
        ->where('paid_at', '>=', now()->subMonths(11)->startOfMonth())
        ->get()
        ->groupBy(fn ($p) => $p->paid_at->format('Y-m'))
        ->map(fn ($g) => ['total' => $g->sum('amount'), 'count' => $g->count()])
        ->sortKeys();

    return Pdf::loadView('editor.report-pdf', compact('user', 'monthly'))
        ->setPaper('a4')
        ->download('laporan-pemasukan-' . now()->format('Y-m') . '.pdf');
}
}
