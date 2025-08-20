<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 👇 Ruxsat etilgan maydonlar
    protected $fillable = [
        'name',
        'email',
        'password',
        'balance', // 👈 Agar siz balansni qo‘shgan bo‘lsangiz
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // 👇 Agar sizda tranzaksiyalar bilan bog‘liqlik bo‘lsa
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}