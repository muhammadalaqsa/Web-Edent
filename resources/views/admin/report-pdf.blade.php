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
    <h1>Laporan Pemasukan per Editor</h1>
    <div class="muted">Dicetak {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead><tr><th>#</th><th>Editor</th><th class="right">Jumlah client</th><th class="right">Pemasukan</th></tr></thead>
        <tbody>
        @foreach ($editors as $i => $e)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $e->name }}</td>
                <td class="right">{{ $e->clients_count }}</td>
                <td class="right">Rp {{ number_format($e->income ?? 0, 0, ',', '.') }}</td>
            </tr>
        @endforeach
            <tr class="total">
                <td colspan="3">Total pembayaran masuk</td>
                <td class="right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>