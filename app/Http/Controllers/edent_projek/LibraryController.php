<?php

namespace App\Http\Controllers\edent_projek;

use App\Http\Controllers\Controller;
use App\Models\edent_projek\Sample;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{
    // ===== SESUAIKAN dengan kolom tabel `order` =====
    private const AMOUNT_COL  = 'total_price';                         // kolom nominal
    private const PAID_STATUS = ['selesai', 'completed', 'paid', 'done']; // status yang dihitung pemasukan

    /** Panggil dari SampleController@show agar tercatat di Histori. */
    public static function recordView(int $sampleId): void
    {
        foreach (['editor', 'client'] as $g) {
            if (Auth::guard($g)->check()) {
                DB::table('watch_histories')->updateOrInsert(
                    ['viewer_guard' => $g, 'viewer_id' => Auth::guard($g)->id(), 'sample_id' => $sampleId],
                    ['watched_at' => now(), 'updated_at' => now()]
                );
                return;
            }
        }
    }

    private function viewer(): array
    {
        foreach (['editor', 'client'] as $g) {
            if (Auth::guard($g)->check()) return [$g, Auth::guard($g)->id()];
        }
        abort(403);
    }

    private function savedSamples(string $table, string $orderCol)
    {
        [$g, $id] = $this->viewer();
        $ids = DB::table($table)->where('viewer_guard', $g)->where('viewer_id', $id)
            ->orderByDesc($orderCol)->pluck('sample_id');

        return Sample::with('editor')->whereIn('id', $ids)->get()
            ->sortBy(fn ($s) => $ids->search($s->id))->values();
    }

    public function history()
    {
        return view('library.videos', [
            'title'  => 'Histori tontonan',
            'videos' => $this->savedSamples('watch_histories', 'watched_at'),
            'empty'  => 'Belum ada video yang kamu tonton.',
        ]);
    }

    public function watchLater()
    {
        return view('library.videos', [
            'title'  => 'Tonton nanti',
            'videos' => $this->savedSamples('watch_laters', 'created_at'),
            'empty'  => 'Daftar tonton nanti masih kosong.',
            'toggle' => true,
        ]);
    }

    public function toggleWatchLater(int $sample)
    {
        [$g, $id] = $this->viewer();
        $q = DB::table('watch_laters')->where(['viewer_guard' => $g, 'viewer_id' => $id, 'sample_id' => $sample]);

        if ($q->exists()) {
            $q->delete();
            $msg = 'Dihapus dari Tonton nanti.';
        } else {
            DB::table('watch_laters')->insert([
                'viewer_guard' => $g, 'viewer_id' => $id, 'sample_id' => $sample,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $msg = 'Ditambahkan ke Tonton nanti.';
        }
        return back()->with('success', $msg);
    }

    public function account()
    {
        [$guard] = $this->viewer();
        return view('library.account', ['guard' => $guard, 'user' => Auth::guard($guard)->user()]);
    }

    /** Khusus client: editor yang pernah di-hire (dari tabel order). */
    public function hired()
    {
        $editors = DB::table('order as o')
            ->join('editor as e', 'o.editor_id', '=', 'e.editor_id')
            ->where('o.client_id', Auth::guard('client')->id())
            ->groupBy('e.editor_id', 'e.name', 'e.skill_level', 'e.experience_years')
            ->select('e.editor_id', 'e.name', 'e.skill_level', 'e.experience_years',
                DB::raw('COUNT(*) as jumlah'), DB::raw('MAX(o.created_at) as terakhir'))
            ->orderByDesc('terakhir')->get();

        return view('library.hired', compact('editors'));
    }

    /** Khusus editor: video milik sendiri. */
    public function myVideos()
    {
        return view('library.videos', [
            'title'  => 'Video saya',
            'videos' => Sample::with('editor')->where('editor_id', Auth::guard('editor')->id())->latest()->get(),
            'empty'  => 'Kamu belum mengunggah video.',
            'manage' => true,
        ]);
    }

    /** Khusus editor: statistik pemasukan mingguan / bulanan / tahunan. */
    public function stats()
    {
        $orders = DB::table('order')
            ->where('editor_id', Auth::guard('editor')->id())
            ->whereIn('status', self::PAID_STATUS)
            ->where('created_at', '>=', now()->subYears(5)->startOfYear())
            ->get([self::AMOUNT_COL . ' as amount', 'created_at'])
            ->map(fn ($o) => ['amount' => (int) $o->amount, 'at' => \Carbon\Carbon::parse($o->created_at)]);

        return view('library.stats', ['series' => [
            'minggu' => $this->bucket($orders, 8, 'week'),
            'bulan'  => $this->bucket($orders, 12, 'month'),
            'tahun'  => $this->bucket($orders, 5, 'year'),
        ]]);
    }

    private function bucket($orders, int $n, string $unit): array
    {
        $rows = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $start = match ($unit) {
                'week'  => now()->startOfWeek()->subWeeks($i),
                'month' => now()->startOfMonth()->subMonths($i),
                default => now()->startOfYear()->subYears($i),
            };
            $end = match ($unit) {
                'week'  => $start->copy()->endOfWeek(),
                'month' => $start->copy()->endOfMonth(),
                default => $start->copy()->endOfYear(),
            };
            $label = match ($unit) {
                'week'  => $start->format('d/m'),
                'month' => $start->format('M y'),
                default => $start->format('Y'),
            };
            $in = $orders->filter(fn ($o) => $o['at']->between($start, $end));
            $rows[] = ['label' => $label, 'total' => $in->sum('amount'), 'count' => $in->count()];
        }
        return $rows;
    }
}
