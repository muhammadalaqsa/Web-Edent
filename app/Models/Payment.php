<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Payment extends Model
{
    protected $fillable = ['order_id', 'method', 'amount', 'status', 'reference', 'payment_url', 'paid_at'];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }

    public function markPaid(): void
    {
        if ($this->status === 'paid') {
            return;
        }
        DB::transaction(function () {
            $this->update(['status' => 'paid', 'paid_at' => now()]);
            Order::whereKey($this->order_id)->where('status', 'pending_payment')->update(['status' => 'paid']);
        });
    }
}
