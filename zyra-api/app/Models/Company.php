<?php

namespace App\Models;

class Company extends BaseModel
{
    protected $fillable = [
        'name',
        'email',
        'cnpj',
        'plan_id',
        'subscription_status',
        'trial_ends_at'
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
