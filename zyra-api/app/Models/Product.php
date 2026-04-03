<?php

namespace App\Models;

use App\Traits\MultiTenant;

class Product extends BaseModel
{
    use MultiTenant;
    protected $table = 'products';

    protected $fillable = [
        'company_id',
        'name',
        'sku',
        'const_price',
        'sale_price',
        'stock',
        'min_stock'
    ];

    protected $casts = [
        'const_price' => 'decimal:2',
        'sale_price' => 'decimal:2'
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    // public function saleItems()
    // {
    //     return $this->hasMany(SaleItem::class);
    // }


}

?>
