<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\OrganisationSmsPurchase;
use Illuminate\Http\Request;

class PackController extends Controller
{
    public function catalogue()
    {
        return view('client.packsms');
    }

    public function purchases()
    {
        $purchases = OrganisationSmsPurchase::userPurchases();
        return view('client.purchases', compact('purchases'));
    }
}
