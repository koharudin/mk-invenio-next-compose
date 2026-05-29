<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategories extends Model
{
    //
    public $table = "kategories_record";

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->slug = $model->id ."-".Str::slug($model->name);
            
        });
    }
}
