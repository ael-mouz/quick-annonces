<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * @tags Membres
 */
class UserController extends Controller
{
    /**
     * List members (admin)
     *
     * Every account, admins first, 10 per page.
     */
    public function index()
    {
        return response()->json(User::orderBy('role')->orderBy('username')->paginate(10));
    }

    /**
     * Delete a member (admin)
     *
     * Also deletes the member's ads. An admin can't delete their own account.
     */
    public function destroy(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 422);
        }

        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
    }
}
