<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'Client'             => DB::table('client')->count(),
            'Editor'             => DB::table('editor')->count(),
            'Guest'              => DB::table('guest')->count(),
            'Order'              => DB::table('order')->count(),
            'Total pendapatan'   => 'Rp ' . number_format(DB::table('order')->sum('total_price'), 0, ',', '.'),
            'Rata-rata rating'   => round(DB::table('review')->avg('rating') ?? 0, 2),
            'Chat'               => DB::table('chat')->count(),
            'Pesan belum dibaca' => DB::table('message')->where('is_read', 0)->count(),
        ];

        $byStatus = DB::table('order')
            ->select('status', DB::raw('COUNT(*) as total'), DB::raw('COALESCE(SUM(total_price),0) as revenue'))
            ->groupBy('status')->get();

        $topServices = DB::table('order')
            ->join('service', 'service.service_id', '=', 'order.service_id')
            ->select('service.title', DB::raw('COUNT(*) as total'), DB::raw('COALESCE(SUM(order.total_price),0) as revenue'))
            ->groupBy('service.service_id', 'service.title')
            ->orderByDesc('total')->limit(5)->get();

        $topEditors = DB::table('editor')
            ->leftJoin('order', 'order.editor_id', '=', 'editor.editor_id')
            ->leftJoin('review', 'review.order_id', '=', 'order.order_id')
            ->select('editor.name',
                DB::raw('COUNT(DISTINCT `order`.order_id) as total_order'),
                DB::raw('ROUND(AVG(review.rating), 2) as avg_rating'))
            ->groupBy('editor.editor_id', 'editor.name')
            ->orderByDesc('total_order')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'byStatus', 'topServices', 'topEditors'));
    }
}