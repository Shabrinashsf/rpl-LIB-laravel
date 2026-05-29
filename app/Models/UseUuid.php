<?php

namespace App\Models;

use Illuminate\Support\Str;

trait UseUuid
{
    protected static function bootUseUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid()->toString();
            }
        });
    }
}