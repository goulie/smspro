<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrganisationSmsPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'sms_pack_id',
        'quantity',
        'purchased_at',
        'user_id',
    ];


    public static function userPurchases()
    {
        return self::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function smsPack()
    {
        return $this->belongsTo(SmsPack::class);
    }
}
