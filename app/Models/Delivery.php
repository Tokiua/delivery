<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Delivery extends Model
{
    protected $fillable = ['title', 'description', 'uuid', 'user_id', 'tenant_id', 'password', 'expires_at'];

    protected static function booted()
    {
        static::creating(function ($delivery) {
            // Genera automáticamente un identificador único seguro
            $delivery->uuid = (string) Str::uuid();
        });
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function files() {
        return $this->hasMany(DeliveryFile::class);
    }
}