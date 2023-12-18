<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('username')->paginate(8);

        return view('pages.users.index', ['users' => $users]);
    }

    public function delete(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('show_users')->with('error', 'Utilisateur introuvable.');
        }

        if ($user->id === $request->user()->id) {
            return redirect()->route('show_users')->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('show_users')->with('success', 'Utilisateur supprimé avec succès.');
    }
}
