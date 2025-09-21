<?php

namespace App\Http\Controllers\Client;

use App\Helpers\SmsHelper;
use App\Http\Controllers\Controller;
use App\Jobs\SendSmsJob;
use Illuminate\Http\Request;
use App\Models\SMS;
use App\Models\Contact;
use App\Models\ContactMessage;
use App\Models\Groupe;
use App\Models\Message;
use App\Models\SmsPack;
use App\Services\OrangeServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SMSController extends Controller
{
    // Liste des SMS
    public function index()
    {
        $smsList = SmsPack::with('contacts')->orderBy('created_at', 'desc')->get();
        $contacts = Contact::userContacts();
        $groups = Groupe::userGroups();
        return view('client.sms.add', compact('smsList', 'contacts', 'groups'));
    }


    public function history()
    {
        $smsList = ContactMessage::UserMessages();
        return view('client.sms.history', compact('smsList'));
    }
    // Envoyer un SMS (via AJAX)
    /* public function store(Request $request)
    {

        try {
            $request->validate([
                'message' => 'required|string|max:500',
                //'recipientType'=> 'required|string|between:contact,group,all',        
            ]);

            if ($request->recipientType == 'contact') {
                $contacts = Contact::whereIn('id', $request->recipients)->get();
            } elseif ($request->recipientType == 'group') {
                $contacts = Contact::whereIn('groupe_id', $request->recipients)->get();
            } else {
                $contacts = Contact::userContacts();
            }


            $sms = Message::create([
                'message' => $request->message,
                'status' => 'pending',
                'body' => $request->message,
                'title' => $request->subject,
                'user_id' => auth()->user()->id
            ]);
            //si la somme des contact est supérieur au solde de l'utilisateur
            $user = Auth::user();
            if ($user->sms_balance < $contacts->count()) {
                return response()->json([
                    'success' => false,
                    'type' => 'info',
                    'message' => 'Désolé : vous pouvez contacter seulement ' . $user->sms_balance . ' contact (s).',
                ], 403);
            }

            foreach ($contacts as $contact) {

                $fullmessage = SmsHelper::formatSmsMessage($contact, $request->message);

                $contactMessage = ContactMessage::create([
                    'message_id' => $sms->id,
                    'contact_id' => $contact->id,
                    'phone_number' => $contact->phone_number,
                    'body_sent' => $request->message,
                    'status' => 'pending',
                    'sent_at' => $request->sendAt ?? now()->addMinutes(5),
                    'user_id' => auth()->user()->id,
                ]);
                //Decrement User SMS balance

                // Vérifier si l’utilisateur a encore des SMS
                if ($user->sms_balance <= 0) {
                    return response()->json([
                        'success' => false,
                        'type' => 'error',
                        'message' => 'Échec : solde SMS insuffisant.',
                    ], 403);
                } else {
                    // Décrémenter le solde utilisateur
                    $user->decrement('sms_balance');
                    //Send SMS
                    $send = new OrangeServices();
                    $send->sendSMS($fullmessage, $contact->phone_number, $contactMessage);
                }
            }


            return response()->json([
                'success' => true,
                'type' => 'success',
                'message' => 'SMS enregistré et en attente d’envoi',
                'sms' => $sms ?? null
            ]);
        } catch (\Exception $ex) {
            Log::error($ex->getMessage());
            return response()->json([
                'success' => false,
                'message' => $ex->getMessage()
            ]);
        }
    } */

    public function store(Request $request)
    {
        try {
            $request->validate([
                'subject' => 'required|string|max:255',
                'message' => 'required|string|max:170',
                'recipientType' => 'required|string|in:contact,group,all',
                'recipients' => 'nullable|array',
                'sendAt' => 'nullable|date',
            ]);

            $user = auth()->user();

            // Récupérer les contacts selon le type
            if ($request->recipientType == 'contact') {
                $contacts = Contact::whereIn('id', $request->recipients)->get();
            } elseif ($request->recipientType == 'group') {
                $contacts = Contact::whereIn('groupe_id', $request->recipients)->get();
            } else {
                $contacts = Contact::userContacts();
            }

            // Vérifier le solde SMS
            if ($user->sms_balance < $contacts->count()) {
                return response()->json([
                    'success' => false,
                    'type' => 'info',
                    'message' => 'Solde insuffisant : vous pouvez contacter seulement ' . $user->sms_balance . ' contact(s).',
                ], 403);
            }

            // Créer le message principal
            $sms = Message::create([
                'title' => $request->subject,
                'body' => $request->message,
                'status' => 'pending',
                'type' => 'sms',
                'user_id' => $user->id,
            ]);

            // Envoi par batch (chunk) pour ne pas surcharger le serveur
            $contacts->chunk(100)->each(function ($chunk) use ($request, $sms, $user) {
                foreach ($chunk as $contact) {
                    $fullMessage = SmsHelper::formatSmsMessage($contact, $request->message);

                    $contactMessage = ContactMessage::create([
                        'message_id' => $sms->id,
                        'contact_id' => $contact->id,
                        'phone_number' => $contact->phone_number,
                        'body_sent' => $request->message,
                        'status' => 'pending',
                        'sent_at' => $request->sendAt ?? now()->addMinutes(5),
                        'user_id' => auth()->user()->id,
                    ]);

                    // Décrémenter le solde utilisateur
                    $user->decrement('sms_balance');

                    // Dispatch le job
                    /* SendSmsJob::dispatch($contactMessage, $fullMessage)
                        ->delay($request->sendAt ?? now()->addSeconds(5)); */

                    /*  SendSmsJob::dispatch($contactMessage, $fullMessage)
                        ->delay($contactMessage->sent_at ?? now()); */

                    // Ajouter le job à la queue
                    /* Chaque minute
                    * * * * * php /chemin/vers/projet/artisan queue:work --queue=default --sleep=3 --tries=3 >> /dev/null 2>&1
                    // Chaque jour
                    0 0 * * * php /chemin/vers/ton/projet/artisan queue:retry all >> /dev/null 2>&1 */
                    if ($contactMessage->status === 'pending' && $request->sendAt) {
                        SendSmsJob::dispatch($contactMessage, $fullMessage)
                            ->delay(now()->diffInSeconds(\Carbon\Carbon::parse($request->sendAt)));
                    } else {
                        SendSmsJob::dispatch($contactMessage, $fullMessage);
                    }
                }
            });

            return response()->json([
                'success' => true,
                'type' => 'success',
                'message' => 'SMS enregistré et envoyé en arrière-plan.',
                'sms' => $sms,
            ]);
        } catch (\Exception $ex) {
            \Log::error($ex->getMessage());
            return response()->json([
                'success' => false,
                'type' => 'error',
                'message' => $ex->getMessage()
            ]);
        }
    }
}
