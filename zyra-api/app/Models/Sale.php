<?php

namespace App\Models;

use App\Traits\MultiTenant;

class Sale extends BaseModel
{
    use MultiTenant;

    protected $fillable = [
        'company_id',
        'user_id',
        'total',
        'payment_method',
        'status'
    ];

    protected $casts = [
        'total' => 'decimal:2'
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

?>
