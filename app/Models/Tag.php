<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use HasFactory, SoftDeletes, UseUuid;

    protected $table = 'tags';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:sT',
        'updated_at' => 'datetime:Y-m-d H:i:sT',
        'deleted_at' => 'datetime:Y-m-d H:i:sT',
    ];

    public function bookTags()
    {
        return $this->hasMany(BookTag::class);
    }
}