<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookTag extends Model
{
    use HasFactory, SoftDeletes, UseUuid;

    protected $table = 'book_tags';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'book_id',
        'tag_id',
    ];

    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i:sT',
        'updated_at' => 'datetime:Y-m-d H:i:sT',
        'deleted_at' => 'datetime:Y-m-d H:i:sT',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}