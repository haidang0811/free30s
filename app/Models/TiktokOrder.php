<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TiktokOrder extends Model
{
    use HasFactory;
    protected $table = 'tiktok_orders';
    protected $fillable = ['user_id', 'link', 'country', 'order_id', 'quantity'];
}
