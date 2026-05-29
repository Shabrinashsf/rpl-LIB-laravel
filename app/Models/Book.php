<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes, UseUuid;

    protected $table = 'books';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'published_year',
        'cover',
        'quantity',
    ];

    protected $casts = [
        'published_year' => 'integer',
        'quantity' => 'integer',
        'created_at' => 'datetime:Y-m-d H:i:sT',
        'updated_at' => 'datetime:Y-m-d H:i:sT',
        'deleted_at' => 'datetime:Y-m-d H:i:sT',
    ];

    public function bookTags()
    {
        return $this->hasMany(BookTag::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'book_tags', 'book_id', 'tag_id')
            ->withTimestamps()
            ->whereNull('book_tags.deleted_at');
    }

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class);
    }

    public function waitlists()
    {
        return $this->hasMany(Waitlist::class);
    }

    public function getCoverUrlAttribute()
    {
        if ($this->cover === null || $this->cover === '') {
            return null;
        }

        if (str_starts_with($this->cover, 'http://') || str_starts_with($this->cover, 'https://')) {
            return $this->cover;
        }

        return rtrim(config('app.be_url'), '/') . $this->cover;
    }
}