<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait MultiTenant
{
    protected static function bootMultiTenant()
    {
        // Sempre filtrar por empresa
        static::addGlobalScope('company', function (Builder $builder) {

            if (auth()->check()) {
                $builder->where('company_id', auth()->user()->company_id);
            }
        });

        // Sempre preencher automaticamente ao criar
        static::creating(function ($model) {
            if (auth()->check() && empty($model->company_id)) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }
}

?>
