<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Contact extends Model
{
    protected $fillable = [
        'organisation_id',
        'groupe_id',
        'fullname',
        'phone_number',
        'user_id'
    ];


    public static function userContacts()
    {
        return self::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
    }
    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function groupe()
    {
        return $this->belongsTo(Groupe::class);
    }

    public function messages()
    {
        return $this->belongsToMany(Message::class, 'message_contact')
            ->withPivot('phone_number', 'body_sent', 'status', 'sent_at')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
