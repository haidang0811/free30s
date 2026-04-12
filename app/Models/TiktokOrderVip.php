<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TiktokOrderVip extends Model
{
    protected $table = 'tiktok_orders_vip';

    protected $fillable = [
        'user_id',
        'link',
        'country',
        'order_id',
        'quantity',
        'status',
        'used_coin',
    ];
    protected $casts = [
        'user_id'  => 'integer',
        'quantity' => 'integer',
        'status'   => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ===== Trạng thái (1-5) =====
    public const STATUS_PENDING  = 1; // Đang chờ
    public const STATUS_QUEUED   = 2; // Hàng đợi
    public const STATUS_RUNNING  = 3; // Đang chạy
    public const STATUS_SUCCESS  = 4; // Thành công
    public const STATUS_CANCELED = 5; // Huỷ / Lỗi

    public static function statusMap(): array
    {
        return [
            self::STATUS_PENDING  => ['Đang chờ',   'bg-warning text-dark'],
            self::STATUS_QUEUED   => ['Hàng đợi',   'bg-info text-dark'],
            self::STATUS_RUNNING  => ['Đang chạy',  'bg-primary'],
            self::STATUS_SUCCESS  => ['Thành công', 'bg-success'],
            self::STATUS_CANCELED => ['Đã huỷ',     'bg-secondary'],
        ];
    }

    // ===== Accessors cho Blade =====
    public function getStatusLabelAttribute(): string
    {
        return static::statusMap()[$this->status][0] ?? 'Không rõ';
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return static::statusMap()[$this->status][1] ?? 'bg-secondary';
    }

    // ===== Quan hệ =====
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ===== Scope tiện dụng (tùy chọn) =====
    public function scopeOfUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
