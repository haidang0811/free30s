<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // vẫn ok khi extend Voyager
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends \TCG\Voyager\Models\User
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Các field cho phép gán hàng loạt (mass assignable).
     * LƯU Ý: Voyager thường dùng mass-assign trong BREAD, nên cần đủ các cột bạn đang dùng.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'avatar',
        'coin',
        'type',
        'provider',
        'provider_id',
        'email_verified_at',
        // nếu bảng bạn còn cột khác muốn cho phép update qua BREAD thì thêm vào đây
    ];

    /**
     * Ẩn khi serialize.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Ép kiểu.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'coin' => 'integer',
        'type' => 'integer',
    ];
}
