<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;
    protected $fillable = [
        'organisation_id',
        'title',
        'body',
        'type',
        'status',
        'user_id'
    ];

    public function organisation()
    {
        return $this->belongsTo(Organisation::class);
    }

    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'message_contact')
            ->withPivot('phone_number', 'body_sent', 'status', 'sent_at')
            ->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function smsMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

}
