<?php
// app/Models/Topup.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';

    protected $fillable = [
        'user_id','amount_vnd','coins','status','reference','transfer_note',
    ];

    protected $casts = [
        'amount_vnd' => 'int',
        'coins'      => 'int',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
