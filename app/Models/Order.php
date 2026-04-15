<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'order_number', 'status', 'order_type',
        'payment_status', 'payment_method', 'table_number',
        'customer_name', 'customer_phone', 'delivery_address',
        'subtotal', 'tax_amount', 'discount_amount',
        'delivery_charge', 'total_amount', 'notes',
        'ordered_at', 'delivered_at'
    ];

    protected $casts = [
        'ordered_at'   => 'datetime',
        'delivered_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}