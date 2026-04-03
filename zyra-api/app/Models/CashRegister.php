<?php

namespace App\Models;

use App\Traits\MultiTenant;

class CashRegister extends BaseModel
{
    use MultiTenant;

    protected $table = 'cash_register';

    protected $fillable = [
        'company_id',
        'user_id',
        'opening_balance',
        'closing_balance',
        'total_sales',
        'opened_at',
        'closed_at',
        'notes'
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime'
    ];
}

?>
