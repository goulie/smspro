<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Groupe extends Model
{
    use HasFactory;

    protected $fillable = [
        'organisation_id',
        'name',
        'description',
        'user_id'
    ];


    public static function userGroups()
    {
        return self::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
    }

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
