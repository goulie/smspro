<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\SMS;
use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\Groupe;
use App\Models\Message;
use App\Models\SmsPack;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Récupérer les messages (une seule requête)
        $messages = ContactMessage::where('user_id', $userId)->get();

        // Compter avec des conditions (plus efficace)
        $countSent = $messages->where('status', 'sent')->count();
        $countPending = $messages->where('status', 'pending')->count();

        // Contacts distincts
        $contactedUsers = $messages->pluck('contact_id')->where('status', 'sent')->unique()->count();

        $campagne = Message::where('user_id', $userId)->get();

        $contacts = Contact::userContacts();

        $groups = Groupe::userGroups();
        return view('client.home', [
            'all_messages' => $campagne,
            'count_messages_sent' => $countSent,
            'count_messages_pending' => $countPending,
            'sms_balance' => Auth::user()->sms_balance,
            'contacted_user' => $contactedUsers,
            'contacts' => $contacts->count(),
            'groups' => $groups->count(),
        ]);
    }

    public function redirect()
    {
        if (Auth::user()->role->name == 'admin') {
            return redirect()->to('/admin');
        } else {
            return redirect()->to('/pro');
        }
    }
}
