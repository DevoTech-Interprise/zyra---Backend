<?php

namespace App\Models;

class Plan extends BaseModel
{
    protected $fillable = [
        'name',
        'price',
        'max_users',
        'max_products',
        'features'
    ];

    protected $casts = [
        'features' => 'array'
    ];

    public function companies()
    {
        return $this->hasMany(Company::class);
    }
}

?>
