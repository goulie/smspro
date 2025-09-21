<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class SmsPack extends Model
{
    protected $fillable = [
        'name',
        'sms_quantity',
        'price'
    ];

    public function purchases()
    {
        return $this->hasMany(OrganisationSmsPurchase::class);
    }
}
