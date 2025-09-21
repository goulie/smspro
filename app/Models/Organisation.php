<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'sender_name',
        'user_id'
    ];

    // Relations
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function smsPurchases()
    {
        return $this->hasMany(OrganisationSmsPurchase::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
