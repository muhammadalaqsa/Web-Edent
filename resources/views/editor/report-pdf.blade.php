<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
    h1 { font-size: 18px; margin-bottom: 2px; }
    .muted { color: #666; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #eee; }
    .right { text-align: right; }
    .total td { font-weight: bold; background: #f7f7f7; }
</style>
</head>
<body>
    <h1>Laporan Pemasukan Editor</h1>
    <div class="muted">{{ $user->name }} · dicetak {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead><tr><th>Bulan</th><th class="right">Transaksi</th><th class="right">Pemasukan</th></tr></thead>
        <tbody>
        @forelse ($monthly as $month => $row)
            <tr>
                <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</td>
                <td class="right">{{ $row['count'] }}</td>
                <td class="right">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada pemasukan.</td></tr>
        @endforelse
        @if ($monthly->isNotEmpty())
            <tr class="total">
                <td>Total</td>
                <td class="right">{{ $monthly->sum('count') }}</td>
                <td class="right">Rp {{ number_format($monthly->sum('total'), 0, ',', '.') }}</td>
            </tr>
        @endif
        </tbody>
    </table>
</body>
</html>