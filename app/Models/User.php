<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Import ini [cite: 66]

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens; // Tambahkan HasApiTokens [cite: 67]

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Tambahkan role [cite: 67]
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}