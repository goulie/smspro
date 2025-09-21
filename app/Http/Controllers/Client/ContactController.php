<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Groupe;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Validation\Rule as ValidationRule;

class ContactController extends Controller
{
    // 1️⃣ Liste des contacts
    public function index()
    {
        $contacts = Contact::userContacts();
        $groups = Groupe::userGroups();
        return view('client.contact.index', compact('contacts', 'groups'));
    }

    public function all()
    {
        $contacts = $contacts = Contact::userContacts();
        return view('client.contact.repertory', compact('contacts'));
    }
    // 2️⃣ Ajouter un contact via AJAX
    public function store(Request $request)
    {
        try {
            $request->validate([
                'fullname' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                ValidationRule::unique('contacts', 'phone_number')->where(function ($query) {
                    return $query->where('user_id', auth()->id());
                }),
                'groupe_id' => 'nullable|integer|exists:groupes,id',
            ]);

            $contact = Contact::create([
                'fullname' => $request->fullname,
                'phone_number' => $request->phone,
                'groupe_id' => $request->groupe_id ?? null,
                'user_id' => auth()->user()->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contact ajouté avec succès',
                'contact' => $contact
            ]);
        } catch (\Exception $ex) {
            return response()->json([
                'success' => false,
                'message' => $ex->getMessage()
            ]);
        }
    }

    // 3️⃣ Voir un contact (pour modal ou édition)


    // ✅ Mettre à jour un contact
    public function update(Request $request, $id)
    {
        try {

            $contact = Contact::where('user_id', auth()->id())->findOrFail($id);

            $request->validate([
                'fullname' => 'required|string|max:255',
                'phone' => [
                    'required',
                    'string',
                    'max:20',
                    ValidationRule::unique('contacts', 'phone_number')
                        ->where(fn($q) => $q->where('user_id', auth()->id()))
                        ->ignore($contact->id),
                ],
                'groupe_id' => 'nullable|integer|exists:groupes,id',
            ]);

            $contact->update([
                'fullname' => $request->fullname,
                'phone_number' => $request->phone,
                'groupe_id' => $request->groupe_id ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contact mis à jour avec succès',
                'contact' => $contact
            ]);
            //code...
        } catch (\Exception $ex) {
            return response()->json([
                'success' => true,
                'message' => $ex->getMessage(),
                'contact' => $request->phone
            ]);
        }
    }

    // ✅ Supprimer un contact
    public function destroy($id)
    {
        $contact = Contact::where('user_id', auth()->id())->findOrFail($id);
        $contact->delete();

        return response()->json([
            'success' => true,
            'message' => 'Contact supprimé avec succès'
        ]);
    }
}
