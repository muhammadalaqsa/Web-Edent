<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $dir = $request->query('sort') === 'asc' ? 'asc' : 'desc';

        $visitors = [
            'today'  => Visit::whereDate('visited_on', today())->count(),
            'last30' => Visit::where('visited_on', '>=', today()->subDays(29))->count(),
            'unique' => Visit::distinct()->count('visitor_key'),
        ];

        $visitsMonthly = Visit::where('visited_on', '>=', now()->subMonths(11)->startOfMonth())
            ->get(['visited_on'])
            ->groupBy(fn ($v) => $v->visited_on->format('Y-m'))
            ->map->count()->sortKeysDesc();

        $orderStats = [
            'total'    => Order::count(),
            'ordering' => Order::whereNotIn('status', ['pending_payment', 'cancelled'])->distinct()->count('client_id'),
            'revenue'  => Payment::where('status', 'paid')->sum('amount'),
            'byStatus' => Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ];

        $editors = User::where('role', 'editor')
            ->withCount(['editorOrders as clients_count' => fn ($q) => $q
                ->whereNotIn('status', ['pending_payment', 'cancelled'])
                ->select(DB::raw('count(distinct client_id)'))])
            ->withSum(['editorPayments as income' => fn ($q) => $q->where('payments.status', 'paid')], 'amount')
            ->orderBy('clients_count', $dir)
            ->get();

        $recentOrders = Order::with(['client', 'editor', 'service'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('visitors', 'visitsMonthly', 'orderStats', 'editors', 'recentOrders', 'dir'));
    }

    public function pdf(Request $request)
{
    $dir = $request->query('sort') === 'asc' ? 'asc' : 'desc';

    $editors = User::where('role', 'editor')
        ->withCount(['editorOrders as clients_count' => fn ($q) => $q
            ->whereNotIn('status', ['pending_payment', 'cancelled'])
            ->select(DB::raw('count(distinct client_id)'))])
        ->withSum(['editorPayments as income' => fn ($q) => $q->where('payments.status', 'paid')], 'amount')
        ->orderBy('clients_count', $dir)
        ->get();

    $total = Payment::where('status', 'paid')->sum('amount');

    return Pdf::loadView('admin.report-pdf', compact('editors', 'total'))
        ->setPaper('a4')
        ->download('laporan-pemasukan-editor-' . now()->format('Y-m-d') . '.pdf');
}
}
