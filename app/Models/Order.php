<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'postal_code',
        'delivery_method',
        'payment_method',
        'payment_slip',
        'payment_reference',
        'khqr_md5',
        'khqr_string',
        'khqr_currency',
        'khqr_amount',
        'paid_at',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'status',
        'tracking_code',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
