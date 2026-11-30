<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'ticket_code',
    'trip_id',
    'total_passengers',
    'ticket_price',
    'admin_fee',
    'total_amount',
    'payment_method',
    'status',
    'payment_proof',
    'checked_in_at',
    'payment_status',
    'paid_at',
    'midtrans_transaction_id',
];

    public function trip() { return $this->belongsTo(Trip::class)->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
    public function passengers() { return $this->hasMany(Passenger::class); }
}
