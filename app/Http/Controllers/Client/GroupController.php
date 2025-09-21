<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\Groupe;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Groupe::userGroups();
        return view('client.groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:groupes,name',
        ]);

        $group = Groupe::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->user()->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Groupe ajouté avec succès',
            'group' => $group
        ]);
    }

    public function show($id)
    {
        $group = Groupe::findOrFail($id);

        return response()->json([
            'success' => true,
            'group' => $group
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:groupes,name,' . $id,
        ]);

        $group = Groupe::findOrFail($id);
        $group->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Groupe mis à jour avec succès',
            'group' => $group
        ]);
    }

    public function destroy($id)
    {
        $group = Groupe::findOrFail($id);

        if ($group->contacts()->exists()) {
            return response()->json([
                'success' => true,
                'type' => 'info',
                'message' => 'Impossible de supprimer le groupe car il contient des contacts'
            ]);
        } else {
            $group->delete();
            return response()->json([
                'success' => true,
                'type' => 'success',
                'message' => 'Groupe supprimé avec succès'
            ]);
        }
    }
}
