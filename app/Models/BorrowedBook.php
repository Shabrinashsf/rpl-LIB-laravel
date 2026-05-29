<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BorrowedBook extends Model
{
    use HasFactory, SoftDeletes, UseUuid;

    protected $table = 'borrowed_books';

    public $incrementing = false;

    protected $keyType = 'string';

    public const STATUS_PENDING = 'pending';

    public const STATUS_BORROWED = 'borrowed';

    public const STATUS_RETURNED = 'returned';

    public const STATUS_OVERDUE = 'overdue';

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'confirmed_by',
        'start_date',
        'due_date',
        'returned_date',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'due_date' => 'datetime',
        'returned_date' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:sT',
        'updated_at' => 'datetime:Y-m-d H:i:sT',
        'deleted_at' => 'datetime:Y-m-d H:i:sT',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function confirmedByAdmin()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}