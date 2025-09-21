<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ContactMessage extends Model
{
    protected $fillable = [
        'message_id',
        'contact_id',
        'phone_number',
        'body_sent',
        'status',
        'sent_at',
        'user_id',
        'resource_url',
        'response_code',
        'response'
    ];

    protected $table = 'contact_messages';
    protected $dates = ['sent_at'];
    public static function UserMessages()
    {
        return self::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
    }

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
