<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS = [
        'pending_payment' => 'Menunggu pembayaran',
        'paid'            => 'Sudah dibayar',
        'in_progress'     => 'Sedang dikerjakan',
        'delivered'       => 'Hasil dikirim',
        'completed'       => 'Selesai',
        'cancelled'       => 'Dibatalkan',
    ];

    protected $fillable = ['code', 'client_id', 'editor_id', 'service_id', 'price', 'brief', 'status', 'delivery_url'];

    public function getRouteKeyName(): string { return 'code'; }

    public function statusLabel(): string { return self::STATUS[$this->status] ?? $this->status; }

    public function client(): BelongsTo  { return $this->belongsTo(User::class, 'client_id'); }
    public function editor(): BelongsTo  { return $this->belongsTo(User::class, 'editor_id'); }
    public function service(): BelongsTo { return $this->belongsTo(Service::class); }
    public function payments(): HasMany  { return $this->hasMany(Payment::class); }
    public function messages(): HasMany  { return $this->hasMany(Message::class); }
}
