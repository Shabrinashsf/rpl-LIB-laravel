<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, UseUuid;

    protected $table = 'users';

    public $incrementing = false;

    protected $keyType = 'string';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'prodi_id',
        'batch',
        'role',
        'profile_img',
        'is_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'prodi_id' => 'string',
        'created_at' => 'datetime:Y-m-d H:i:sT',
        'updated_at' => 'datetime:Y-m-d H:i:sT',
        'deleted_at' => 'datetime:Y-m-d H:i:sT',
    ];

    public function prodi()
    {
        return $this->belongsTo(Prodi::class);
    }

    public function borrowedBooks()
    {
        return $this->hasMany(BorrowedBook::class);
    }

    public function confirmedByAdmin()
    {
        return $this->hasMany(BorrowedBook::class, 'confirmed_by');
    }

    public function waitlists()
    {
        return $this->hasMany(Waitlist::class);
    }

    public function getProdiNameAttribute()
    {
        return $this->prodi?->name;
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}