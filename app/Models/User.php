<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'bio'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool  { return $this->role === 'admin'; }
    public function isEditor(): bool { return $this->role === 'editor'; }
    public function isClient(): bool { return $this->role === 'client'; }

    public function services(): HasMany     { return $this->hasMany(Service::class, 'editor_id'); }
    public function samples(): HasMany      { return $this->hasMany(Sample::class, 'editor_id'); }
    public function editorOrders(): HasMany { return $this->hasMany(Order::class, 'editor_id'); }
    public function clientOrders(): HasMany { return $this->hasMany(Order::class, 'client_id'); }

    public function editorPayments(): HasManyThrough
    {
        return $this->hasManyThrough(Payment::class, Order::class, 'editor_id', 'order_id');
    }
}
